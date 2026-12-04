# Vertscend CRM

## First-time setup

Install the Composer dependencies, configure the web server to serve the `public/` directory, and open `/install` in a browser. The setup wizard checks PHP extensions and directory permissions, saves the MySQL connection settings, and runs migrations and seeders. It does not drop existing tables. On success, it creates `storage/installed` and disables the setup routes.

## Building module packages

Build a ZIP containing one or more modules and all dependencies declared in their `module.json` files:

```sh
php artisan modules:package Clients
php artisan modules:package Projects Employees --output=storage/app/project-team.zip
```

The archive contains `Modules/` folders and `module-package.json`; extract it at the application root. It does not contain the shared application core. The package includes the transitive dependencies declared by each selected module, which may add related modules to the archive.

The feature modules are also organized under `Modules/`: Attendance, BankAccount, Contracts, Estimates, Events, Expenses, Holidays, Invoices, KnowledgeBase, Leads, Leaves, Messages, Notices, Orders, Payments, Products, Reports, RolesPermissions, Tickets, and Timelogs. The Contracts, Payments, Products, and RolesPermissions modules own their route files. Several older feature routes and legacy schema migrations remain in the shared application, so module archives are not standalone Laravel applications.

### Removing or renaming modules

Module discovery is intentionally uncached so that deleted or renamed module folders are not loaded from stale module metadata. Any module folder ending in `_old` is automatically treated as disabled, even if its manifest or activation status still identifies it as enabled. For other folder renames, disable the module with `php artisan module:disable ModuleName` before renaming it. Disabled modules do not register their service providers or appear as available user modules.
Shared login, dashboard, attendance, shift-schedule, and reminder flows skip optional Holiday, Event, Lead, Estimate, and Expense integrations when those modules are absent. Their module-specific report pages are unavailable when the backing module is missing.

After deleting a module folder, refresh Composer's optimized class map and Laravel's caches:

```sh
composer dump-autoload --no-scripts
php artisan optimize:clear
php artisan module:list
php artisan serve
```

Only keep dependencies on modules that are still present in each module's `module.json`. Existing database tables and records are not deleted when module code is removed; do not run destructive migrations as part of module cleanup.

### Plugins used in the app

<ol>
    <li>
        <strong>Bootstrap 4 </strong> - <a href="https://getbootstrap.com/">https://getbootstrap.com/</a>
    </li>
    <li>
        <strong>Moment.js </strong> - <a href="https://momentjs.com/">https://momentjs.com/</a>
    </li>
    <li>
        <strong>Bootstrap Select</strong> - <a href="https://developer.snapappointments.com/bootstrap-select/">https://developer.snapappointments.com/bootstrap-select/</a>
    </li>
    <li>
        <strong>Datepicker </strong> - <a href="https://github.com/qodesmith/datepicker">https://github.com/qodesmith/datepicker</a>
    </li>
    <li>
        <strong>Fontawesome </strong> - <a href="https://fontawesome.com/">https://fontawesome.com/</a>
    </li>
    <li>
        <strong>Bootstrap Icons (used in menu) </strong> - <a href="https://icons.getbootstrap.com/">https://icons.getbootstrap.com/</a>
    </li>
    <li>
        <strong>Dropify (used for file uploads) </strong> - <a href="https://github.com/JeremyFagis/dropify">https://github.com/JeremyFagis/dropify</a>
    </li>
    <li>
        <strong>sweetalert2 (used for alerts and notifications)</strong> - <a href="https://sweetalert2.github.io/">https://sweetalert2.github.io/</a>
    </li>
    <li>
        <strong>Quilljs (used for rich text editor)</strong> - <a href="https://quilljs.com/">https://quilljs.com/</a>
    </li>
    <li>
        <strong>Frappe Charts</strong> - <a href="https://frappe.io/charts">https://frappe.io/charts</a>
    </li>
    <li>
        <strong>Bootstrap MultiDatesPicker</strong> - <a href="https://github.com/uxsolutions/bootstrap-datepicker">https://github.com/uxsolutions/bootstrap-datepicker</a>
    </li>
    <li>
        <strong>Bootstrap Colorpicker</strong> - <a href="https://github.com/itsjavi/bootstrap-colorpicker">https://github.com/itsjavi/bootstrap-colorpicker</a>
    </li>
    <li>
        <strong>jQuery UI (used for sortable items)</strong> - <a href="https://jqueryui.com/">https://jqueryui.com/</a>
    </li>
    <li>
        <strong>Highlight JS (used for highlight html content)</strong> - <a href="https://github.com/highlightjs/highlight.js">highlight.min.js</a>
    </li>
    <li>
        <strong>Chart.js</strong> - <a href="https://www.chartjs.org/">https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.5.0/Chart.min.js</a>
    </li>
    <li>
        <strong>Image Picker</strong> - <a href="https://rvera.github.io/image-picker/">https://rvera.github.io/image-picker/</a>
    </li>
    <li>
        <strong>Cropper.js</strong> - <a href="https://github.com/fengyuanchen/cropperjs">https://github.com/fengyuanchen/cropperjs</a>
    </li>
</ol>
