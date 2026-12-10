<?php
declare(strict_types=1);
// Explicit loading order, no framework or runtime package manager.
require_once __DIR__.'/Domain/catalogue.php';
require_once __DIR__.'/Domain/enquiry.php';
require_once __DIR__.'/Domain/recommendations.php';
require_once __DIR__.'/Services/booking.php';
require_once __DIR__.'/Services/request-guard.php';
require_once __DIR__.'/Services/backup.php';
require_once __DIR__.'/Services/notifications.php';
require_once __DIR__.'/Content/journeys.php';
require_once __DIR__.'/Content/safari-facts.php';
require_once __DIR__.'/Content/experience.php';
require_once __DIR__.'/Content/photography.php';
require_once __DIR__.'/Content/rooms.php';
require_once __DIR__.'/Http/routes.php';
require_once __DIR__.'/Http/redirects.php';
require_once __DIR__.'/View/helpers.php';
require_once __DIR__.'/View/metadata.php';
require_once __DIR__.'/View/layout.php';
foreach(['poster','photography','intro','finder','cross-sell','safari-catalogue','safari-facts','experience','decision','rooms','booking-form'] as $component)require_once dirname(__DIR__).'/views/components/'.$component.'.php';
require_once __DIR__.'/Http/BookingController.php';
require_once __DIR__.'/Services/reservations.php';
require_once __DIR__.'/Services/staff-auth.php';
require_once __DIR__.'/Http/StaffController.php';
require_once __DIR__.'/Http/Router.php';
