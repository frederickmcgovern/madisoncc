// Handle Required fields that just need required check
function validateGenericTextReq(field, label = "Field") {
	const value = field?.value.trim();

	if (value === "") {
		return label + " is required.\n";
	}
	return "";
}

// Handle validation of fields in dropdown controls
function validateDropdown(field, label, allowedValues = []) {
	const value = field?.value.trim();

	if (value === "") {
		return label + " is required.\n";
	}
	if (!allowedValues.includes(value)) {
		return label + " must be one of: " + allowedValues.join(", ") + ".\n";
	}
	return "";
}

// Handle fields that are typically required. Can override though
function validateEmail(field, required = true) {
	const value = field?.value.trim();

	if (value === "" && required === true) {
		return "No Email was entered.\n";
	} else if (
		(value !== "" && (!value.includes(".") || !value.includes("@"))) ||
		/[^a-zA-Z0-9.@_-]/.test(value)
	) {
		return "The Email address is invalid.\n";
	}
	return "";
}

function validatePassword(field, required = true) {
	const value = field?.value.trim();

	if (value === "" && required === true) {
		return "No Password was entered.\n";
	} else if (value !== "") {
		if (value.length < 6) {
			return "Passwords must be at least 6 characters.\n";
		}
		if (!/[a-z]/.test(value) || !/[A-Z]/.test(value) || !/[0-9]/.test(value)) {
			return "Passwords require one each of a-z, A-Z and 0-9.\n";
		}
	}
	return "";
}

function validateUsername(field, required = true) {
	const value = field?.value.trim();

	if (value === "" && required === true) {
		return "No Username was entered.\n";
	} else if (value !== "") {
		if (value.length < 5) {
			return "Usernames must be at least 5 characters.\n";
		}
		if (/[^a-zA-Z0-9_-]/.test(value)) {
			return "Only a-z, A-Z, 0-9, - and _ allowed in Usernames.\n";
		}
	}
	return "";
}

function validateEventDate(field, label = "Date") {
	const value = field?.value.trim();

	if (value === "") {
		return label + " is required.\n";
	}

	const inputDate = new Date(value);
	inputDate.setHours(0, 0, 0, 0);
	
	const today = new Date();
	today.setHours(0, 0, 0, 0);

	if (isNaN(inputDate)) {
		return label + " is not a valid date.\n";
	}

	if (inputDate < today) {
		return label + " cannot be in the past.\n";
	}

	const twoYearsFromNow = new Date();
	twoYearsFromNow.setFullYear(today.getFullYear() + 2);

	if (inputDate > twoYearsFromNow) {
		return label + " cannot be more than 2 years in the future.\n";
	}

	return "";
}

function validateDate(field, label = "Date") {
	const value = field?.value.trim();

	if (value === "") {
		return label + " is required.\n";
	}

	const inputDate = new Date(value);

	if (isNaN(inputDate)) {
		return label + " is not a valid date.\n";
	}

	return "";
}

function validateTimeFormat(field, label = "Time") {
	const value = field?.value.trim();

	if (value === "") {
		return label + " is required.\n";
	}

	// Accept HH:MM or HH:MM:SS
	const validTime = /^\d{2}:\d{2}(:\d{2})?$/;

	if (!validTime.test(value)) {
		return value + " must be in HH:MM format.\n";
	}

	return "";
}


function validateURL(field, required = true) {
	const value = field?.value.trim();

	if (value === "" && required === true) {
		return "URL is required.\n";
	}
	if (value !== "" && !/^https?:\/\/[^\s$.?#].[^\s]*$/i.test(value)) {
		return "URL must be a valid link starting with http or https\n";
	}
	return "";
}

function validateNumeric(field, label = "Field", required = true) {
	const value = field?.value.trim();

	if (value === "" && required === true) {
		return label + " is required.\n";
	}
	if (value !== "" && isNaN(value)) {
		return label + " must be a valid number.\n";
	}
	return "";
}

// Handle fields that are typically not required. Can override though
function validatePhone(field, required = false) {
	const value = field?.value.trim();

	if (value === "" && required === true) {
		return "Phone number is required.\n";
	}
	if (value !== "" && !/^[0-9\s\-()+]{7,20}$/.test(value)) {
		return "Phone number contains invalid characters.\n";
	}
	return "";
}

function validateName(field, label = "Name", required = false) {
	const value = field?.value.trim();

	if (value === "" && required === true)
		return label + " is required.\n";
	else if (value !== "" && /^[\p{L}\s'-]+$/u/.test(value))
		return label + " can only contain letters, spaces, apostrophes, or hyphens.\n";

	return "";
}

function validateISBN(field, required = false) {
	const value = field?.value.trim();

	if (value === "" && required === true) {
		return "ISBN is required.\n";
	}
	if (value !== "" && !/^(\d{10}|\d{13})$/.test(value)) {
		return "ISBN must be either 10 or 13 digits.\n";
	}
	return "";
}





// Helper functions
function validateFinal(fail) {
	if (fail === "") return true;
	alert(fail);
	return false;
}

function compareDates(startField, endField, startLabel, endLabel) {
	const startValue = startField?.value.trim();
	const endValue = endField?.value.trim();

	if (startValue !== "" && endValue !== "") {
		const startDate = new Date(startValue);
		const endDate = new Date(endValue);

		if (!isNaN(startDate) && !isNaN(endDate) && endDate < startDate) {
			return endLabel + " cannot be before " + startLabel + ".\n";
		}
	}
	return "";
}



// Functions called by each insert_*.php form
function validateBookRecommendation(form) {
	let fail = "";

	// Required fields
	fail += validateGenericTextReq(form.title, "Book Title");
	fail += validateName(form.author, "Author", true);
	fail += validateGenericTextReq(form.reason, "Reason for Recommendation");
	fail += validateDropdownEnum(form.is_active, "Active Recommendation", ["0", "1"]);

	// Optional fields
	fail += validateISBN(form.isbn, false);

	return validateFinal(fail);
}

function validateContact(form) {
	console.log("validateContact was called");
	let fail = "";

	// Required fields
	fail += validateDropdown(form.contact_category, "Contact Category", [
		"Homepage", "Humanitarian", "Library", "Education"
	]);
	fail += validateName(form.name, "Name", true);
	fail += validateGenericTextReq(form.address1, "Street");
	fail += validateGenericTextReq(form.address2, "City State Zipcode");

	// Optional fields
	fail += validatePhone(form.phone_number, false);
	fail += validateEmail(form.email, false);

	return validateFinal(fail);
}

function validateEvent(form) {
	let fail = "";

	// Required fields
	fail += validateGenericTextReq(form.name, "Event Name");
	fail += validateEventDate(form.date, "Event Date");
	fail += validateTimeFormat(form.time, "Event Time");
	fail += validateDropdown(form.category, "Category", [
		"Homepage", "Humanitarian", "Library", "Education"
	]);
	fail += validateGenericTextReq(form.location, "Location");

	// Optional fields
	fail += validatePhone(form.phone_number, false);

	return validateFinal(fail);
}

function validateFeaturedArticle(form) {
	let fail = "";

	// Required fields
	fail += validateGenericTextReq(form.title, "Article Title");
	fail += validateURL(form.content_url, true);
	fail += validateDropdown(form.category, "Category", [
		"Library", "Education", "Health", "Community"
	]);
	fail += validateDropdownEnum(form.is_featured, "Is Featured", ["0", "1"]);

	return validateFinal(fail);
}

function validateLibraryCard(form) {
	let fail = "";

	// Required fields
	fail += validateName(form.full_name, "Full Name", true);
	fail += validateEmail(form.email, true);
	fail += validateGenericTextReq(form.address, "Address");
	fail += validateDropdownEnum(form.is_active, "Active Status", ["0", "1"]);

	// Optional fields
	fail += validatePhone(form.phone_number, false);

	return validateFinal(fail);
}

function validateNotice(form) {
	let fail = "";

	// Required fields
	fail += validateGenericTextReq(form.message, "Notice Message");
	fail += validateEventDate(form.start_date, "Start Date");
	fail += validateEventDate(form.end_date, "End Date");

	// Cross-date check
	fail += compareDates(form.start_date, form.end_date, "Start Date", "End Date");

	return validateFinal(fail);
}

function validateResource(form) {
	let fail = "";

	// Required field
	fail += validateGenericTextReq(form.resource_name, "Resource Name");

	return validateFinal(fail);
}

function validateRole(form) {
	let fail = "";

	// Required field
	fail += validateGenericTextReq(form.role_name, "Role Name");

	return validateFinal(fail);
}

function validateUser(form) {
	let fail = "";

	// Required fields
	fail += validateUsername(form.username, true);
	fail += validateEmail(form.email, true);
	fail += validatePassword(form.password, true);

	return validateFinal(fail);
}

function validateUserResource(form) {
	let fail = "";

	// Required fields
	fail += validateNumeric(form.user_id, "User");
	fail += validateNumeric(form.resource_id, "Resource");

	return validateFinal(fail);
}

function validateUserRole(form) {
	let fail = "";

	// Required fields
	fail += validateNumeric(form.user_id, "User");
	fail += validateNumeric(form.role_id, "Role");

	return validateFinal(fail);
}

function validateVolunteer(form) {
	let fail = "";

	// Required fields
	fail += validateName(form.name, "Name", true);
	fail += validateEmail(form.email, true);
	fail += validateDropdownEnum(form.preferred_contact_method, "Preferred Contact Method", ["Phone", "Email", "Text"]);
	fail += validateDropdownEnum(form.is_active, "Active Status", ["0", "1"]);

	// Optional fields
	fail += validatePhone(form.phone_number, false);

	return validateFinal(fail);
}

function validatePasswordUpdate(form) {
	let fail = "";

	// Required fields
	fail += validateUsername(form.username, true);
	fail += validatePassword(form.new_password, true);

	const current = form.current_password?.value.trim();
	if (current === "") {
		fail += "Current Password is required.\n";
	}

	return validateFinal(fail);
}

function validateLibraryCatalog(form) {
	let fail = "";

	// Required fields
	fail += validateISBN(form.isbn, true);
	fail += validateGenericTextReq(form.title, "Book Title");
	fail += validateName(form.author, "Author", true);
	fail += validateGenericTextReq(form.category, "Category");
	fail += validateGenericTextReq(form.location, "Location");
	fail += validateGenericTextReq(form.phys_desc, "Physical Description");

	return validateFinal(fail);
}

function validateEducationInfoRequest(form) {
	let fail = "";

	// Required fields
	fail += validateName(form.name, "Full Name", true);
	fail += validateGenericTextReq(form.address, "Address");
	fail += validateDropdown(form.vendor, "Vendor", 
	["Gridstone Inc", "Valley Strong", "Bison", "Fremont"]);
	fail += validateGenericTextReq(form.comments, "Comments");

	// Optional fields
	fail += validateEmail(form.email, false);
	fail += validatePhone(form.phone_number, false);

	return validateFinal(fail);
}
