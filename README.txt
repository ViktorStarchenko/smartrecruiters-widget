SmartRecruiters Job Widget – Documentation
This plugin displays job postings from SmartRecruiters using a customizable filter interface.

🔧 Shortcode
Use the [smartrecruiters_jobs] shortcode to display the job list.

Example:
[smartrecruiters_jobs company_id="YourCompanyId" show_region="1" show_custom_fields="1" custom_fields="123abc,456def"]


🛠️ Available Attributes
Attribute	Description	Default
company_id	Your SmartRecruiters company ID	GreencrossPetWellnessCompany
show_region	Show region filter (1 = yes, 0 = no)	1
show_city	Show city filter	1
show_location	Show full location filter	1
show_department	Show department filter	1
show_role_type	Show role type filter	1
show_custom_fields	Show dropdowns for custom fields	1
custom_fields	Comma-separated list of custom field IDs to show	""
custom_labels	JSON object mapping custom field IDs to labels	""
label_region	Label text for Region filter	Region
label_city	Label for City filter	City
label_location	Label for Full Location filter	Location
label_department	Label for Department filter	Department
label_role_type	Label for Role Type filter	Role Type

[smartrecruiters_jobs
    company_id="YourCompany"
    show_custom_fields="1"
    custom_fields="abc123"
    custom_labels='{"abc123": "Country"}']


⚙️ Admin Settings
You can set default shortcode values in the admin area:

Go to Settings → SmartRecruiters Widget.

Enter your defaults (e.g., company ID, which filters to show).

These values will be used when no values are specified in the shortcode.


[smartrecruiters_jobs company_id="GreencrossPetWellnessCompany" show_region="1" show_city="1" show_location="0" show_department="0" show_role_type="1" show_custom_fields="1" custom_fields="636b40c2ab82bc07729d291a,636b40c2ab82bc07729d291b" label_region="Region Test" label_role_type="Position" custom_labels='{"636b40c2ab82bc07729d291a":"CF Brands","COUNTRY":"CF Country","636b40c2ab82bc07729d291b": "CF Departments"}']

["636b40c2ab82bc07729d291a" => "CF Brands","COUNTRY":"CF Country","636b40c2ab82bc07729d291b" => "CF Departments"]