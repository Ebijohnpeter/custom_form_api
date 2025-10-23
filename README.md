1. custom_form_api.info.yml

Purpose: Provides Drupal with basic module information.

Contents:

Module name, description, type, core version, and dependencies.

Declares the module to Drupal so it can be enabled.



2. custom_form_api.install

Purpose: Handles installation tasks, such as creating the custom database table.

Typical tasks:

Define the table structure (id, name, email, message, created).

Ensure it’s created when the module is installed.

Optionally, handle cleanup on uninstall.



3. custom_form_api.routing.yml

Purpose: Defines custom URLs/routes for the module.

Example routes:

/custom-form-api → Displays the form and submissions table.

Can be used to attach controllers or other pages.



4. custom_form_api.libraries.yml

Purpose: Defines CSS and JS libraries for the module.

Used to style:

The table (custom_table.css)

Libraries are attached to pages or forms as needed.



5. src/Form/CustomForm.php

Purpose: Defines the custom form.

Key responsibilities:

Build the form fields (name, email, message) and submit button.

Add server-side validation (e.g., required fields, valid email).

Save submitted data to the custom database table.

Sanitize user inputs before saving.



6. src/Controller/FormPageController.php

Purpose: Builds the page displaying the form and submissions table.

Key responsibilities:

Load and render the CustomForm form.

Query the database for existing submissions.

Build a renderable table array to display submissions.

Attach module CSS library for form/table styling.



7. src/Plugin/rest/resource/CustomDataResource.php

Purpose: Provides a REST API endpoint (/api/custom-form-data) for external access.

Key responsibilities:

Implements the get() method to return JSON of form submissions.

Uses dependency injection to access the database, logger, and current user.

Ensures the endpoint can handle anonymous GET requests.

Makes submissions available in a standard JSON format.



8. CSS Files

css/custom_table.css → Styles the submissions table: striped rows, hover effects, responsive.

css/custom_form.css → Styles the form: input fields, labels, submit button, focus, error messages.



9. Integration Flow

User visits /custom-form-api → FormPageController renders page.

Page shows:

Custom form (from CustomForm.php)

Table of previous submissions (queried from the database).

User submits the form → CustomForm.php validates and saves data.

Submitted data immediately appears in the table.

Optional: External systems can fetch submissions via REST API (CustomDataResource.php) at /api/custom-form-data.

Styling is applied automatically via the module’s libraries.

