<?php

class Schedule
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    // Get provider's weekly schedule
    public function getWeeklySchedule($provider_id)
    {
        $query = "SELECT * FROM provider_schedules 
                  WHERE provider_id = ? 
                  ORDER BY FIELD(day_of_week, 'monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday')";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$provider_id]);

        $schedule = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $schedule[$row['day_of_week']] = $row;
        }

        return $schedule;
    }

    // Save or update weekly schedule
    public function saveWeeklySchedule($provider_id, $scheduleData)
    {
        $days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];

        foreach ($days as $day) {
            // If the day is not present in POST data, it means the provider turned it OFF
            $data = $scheduleData[$day] ?? [];
            $is_available = isset($data['is_available']) ? 1 : 0;

            $break_start = !empty($data['break_start']) ? $data['break_start'] : null;
            $break_end   = !empty($data['break_end'])   ? $data['break_end']   : null;

            // Only update times if the day is being set as available AND times are provided
            // This prevents overwriting existing valid times with NULL when a day is toggled off
            $start_time = !empty($data['start_time']) ? $data['start_time'] : null;
            $end_time   = !empty($data['end_time'])   ? $data['end_time']   : null;

            // Check if schedule exists for this day
            $check_query = "SELECT id, start_time, end_time FROM provider_schedules WHERE provider_id = ? AND day_of_week = ?";
            $check_stmt  = $this->conn->prepare($check_query);
            $check_stmt->execute([$provider_id, $day]);
            $existing = $check_stmt->fetch(PDO::FETCH_ASSOC);

            if ($existing) {
                // Preserve existing times if the new submission doesn't provide them
                // (e.g. provider toggled the day OFF — keep their hours for when they turn it back ON)
                if ($start_time === null) $start_time = $existing['start_time'];
                if ($end_time   === null) $end_time   = $existing['end_time'];

                $query = "UPDATE provider_schedules 
                          SET is_available = ?, start_time = ?, end_time = ?, break_start = ?, break_end = ?
                          WHERE provider_id = ? AND day_of_week = ?";
                $stmt = $this->conn->prepare($query);
                $stmt->execute([$is_available, $start_time, $end_time, $break_start, $break_end, $provider_id, $day]);
            } else {
                // Insert new row — only mark available if valid times exist
                if ($start_time === null || $end_time === null) {
                    $is_available = 0;
                }
                $query = "INSERT INTO provider_schedules (provider_id, day_of_week, is_available, start_time, end_time, break_start, break_end)
                          VALUES (?, ?, ?, ?, ?, ?, ?)";
                $stmt = $this->conn->prepare($query);
                $stmt->execute([$provider_id, $day, $is_available, $start_time, $end_time, $break_start, $break_end]);
            }
        }

        return true;
    }

    // Get special dates (holidays, custom hours)
    public function getSpecialDates($provider_id, $start_date = null, $end_date = null)
    {
        if ($start_date && $end_date) {
            $query = "SELECT * FROM provider_special_dates 
                      WHERE provider_id = ? AND date BETWEEN ? AND ?
                      ORDER BY date ASC";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$provider_id, $start_date, $end_date]);
        } else {
            $query = "SELECT * FROM provider_special_dates 
                      WHERE provider_id = ? AND date >= CURDATE()
                      ORDER BY date ASC";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$provider_id]);
        }

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Add special date
    public function addSpecialDate($provider_id, $date, $is_available, $start_time, $end_time, $reason)
    {
        $query = "INSERT INTO provider_special_dates (provider_id, date, is_available, start_time, end_time, reason)
                  VALUES (?, ?, ?, ?, ?, ?)
                  ON DUPLICATE KEY UPDATE 
                  is_available = VALUES(is_available),
                  start_time = VALUES(start_time),
                  end_time = VALUES(end_time),
                  reason = VALUES(reason)";

        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$provider_id, $date, $is_available, $start_time, $end_time, $reason]);
    }

    // Delete special date
    public function deleteSpecialDate($id, $provider_id)
    {
        $query = "DELETE FROM provider_special_dates WHERE id = ? AND provider_id = ?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$id, $provider_id]);
    }

    // Check if provider is available on a specific date and time
    public function isAvailable($provider_id, $date, $start_time, $end_time)
    {
        // First check special dates
        $special_query = "SELECT * FROM provider_special_dates 
                          WHERE provider_id = ? AND date = ?";
        $stmt = $this->conn->prepare($special_query);
        $stmt->execute([$provider_id, $date]);
        $special = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($special) {
            if (!$special['is_available']) {
                return false; // Day off/Holiday: 100% Unavailable
            }
            // Special Available Day (Custom Hours)
            if ($special['start_time'] && $special['end_time']) {
                // If specific hours are set, respect them
                return ($start_time >= $special['start_time'] && $end_time <= $special['end_time']);
            }
            // If no specific times are set for the custom available day, assume full availability
            return true;
        }

        // Only if NO special date exists, check the regular weekly schedule

        // Check regular weekly schedule
        $day_of_week = strtolower(date('l', strtotime($date)));
        $schedule_query = "SELECT * FROM provider_schedules 
                           WHERE provider_id = ? AND day_of_week = ?";
        $stmt = $this->conn->prepare($schedule_query);
        $stmt->execute([$provider_id, $day_of_week]);
        $schedule = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$schedule || !$schedule['is_available']) {
            return false;
        }

        // Check if time is within working hours
        if ($start_time < $schedule['start_time'] || $end_time > $schedule['end_time']) {
            return false;
        }

        // Check if time conflicts with break
        if ($schedule['break_start'] && $schedule['break_end']) {
            if ($start_time < $schedule['break_end'] && $end_time > $schedule['break_start']) {
                return false; // Conflicts with break time
            }
        }

        return true;
    }

    // Copy schedule from one day to another
    public function copySchedule($provider_id, $from_day, $to_day)
    {
        $query = "SELECT * FROM provider_schedules WHERE provider_id = ? AND day_of_week = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$provider_id, $from_day]);
        $source = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$source) {
            return false;
        }

        $insert_query = "INSERT INTO provider_schedules (provider_id, day_of_week, is_available, start_time, end_time, break_start, break_end)
                         VALUES (?, ?, ?, ?, ?, ?, ?)
                         ON DUPLICATE KEY UPDATE
                         is_available = VALUES(is_available),
                         start_time = VALUES(start_time),
                         end_time = VALUES(end_time),
                         break_start = VALUES(break_start),
                         break_end = VALUES(break_end)";

        $stmt = $this->conn->prepare($insert_query);
        return $stmt->execute([
            $provider_id,
            $to_day,
            $source['is_available'],
            $source['start_time'],
            $source['end_time'],
            $source['break_start'],
            $source['break_end']
        ]);
    }
}
