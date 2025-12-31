<?php
function getContactByCategory(mysqli $dbc, string $category): ?array {
    $sql = "SELECT contact_name, address1, address2, phone_number, email
            FROM view_contacts_summary
            WHERE contact_category = ?";

    if ($stmt = $dbc->prepare($sql)) {
        $stmt->bind_param("s", $category);
        $stmt->execute();
        $result = $stmt->get_result();
        $contact = $result->fetch_assoc();
        $stmt->close();
        return $contact ?: null;
    }
    return null;
}

# Create a helper function to determine if year is a leap year. Returns true if leap year
function isLeapYear($year) {
    return ($year % 4 === 0 && ($year % 100 !== 0 || $year % 400 === 0));
}

function isValidDate($month, $day, $year) {
	# Define $lastDay as 31
	$lastDay = 31; 
	
	# Modify $lastDay based on month
	if ($month == 4 || $month == 6 || $month == 9 || $month == 11) {
        $lastDay = 30;
    }
	# Handle leap year
	elseif ($month == 2) {
        if (isLeapYear($year)) {
            $lastDay = 29;
        } 
		else {
            $lastDay = 28;
        }
    }
	
	# Determine if $day is > $lastDay
	if ($day < 1 || $day > $lastDay) {
        return false;
    }
	
	return true;
}
?>