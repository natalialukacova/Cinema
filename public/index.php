<?php

use App\Core\Autoloader;
use App\Core\Database;
use App\Core\Router;
use App\Core\View;
use App\Controllers\Website\HomeController;
use App\Repositories\MovieRepository;
use App\Services\MovieService;
use App\Controllers\Auth\AuthController;
use App\Repositories\UserRepository;
use App\Services\UserService;
use App\Controllers\Website\ProfileController;
use App\Controllers\Website\MovieController;
use App\Repositories\ShowingRepository;
use App\Controllers\Website\ProgramController;
use App\Repositories\VenueRepository;
use App\Services\ProgramService;
use App\Repositories\BookingRepository;
use App\Services\BookingService;
use App\Controllers\Website\BookingController;
use App\Repositories\AdminRepository;
use App\Services\AdminService;
use App\Controllers\Admin\AdminController;
use App\Core\AdminGuard;
use App\Controllers\Admin\AdminMovieController;
use App\Services\AdminShowingService;
use App\Controllers\Admin\AdminShowingController;
use App\Repositories\NewsRepository;
use App\Services\NewsService;
use App\Controllers\Admin\AdminNewsController;
use App\Controllers\Website\NewsController;
use App\Repositories\CompanyRepository;
use App\Services\CompanyService;
use App\Controllers\Admin\AdminCompanyController;
use App\Repositories\OpeningHourRepository;
use App\Services\OpeningHourService;
use App\Controllers\Admin\AdminOpeningHourController;
use App\Services\EmailService;
use App\Services\ContactService;
use App\Controllers\Website\ContactController;
use App\Repositories\InvoiceRepository;
use App\Services\InvoiceService;
use App\Controllers\Admin\AdminInvoiceController;
use App\Controllers\Website\CustomerInvoiceController;

session_set_cookie_params([
    "httponly" => true,
    "secure" => !empty($_SERVER["HTTPS"])
        && $_SERVER["HTTPS"] !== "off",
    "samesite" => "Lax"
]);

session_start();

require_once __DIR__
    . "/../src/Core/Autoloader.php";

Autoloader::register();

require_once __DIR__ . "/../vendor/autoload.php";

$config = require __DIR__ . "/../config/database.php";

try {
    $database = new Database($config);
    $pdo = $database->getConnection();
} catch (PDOException $error) {
    error_log($error->getMessage());
    http_response_code(500);
    exit("Database connection failed.");
}

// Repositories
$movieRepository = new MovieRepository($pdo);
$showingRepository = new ShowingRepository($pdo);
$venueRepository = new VenueRepository($pdo);
$userRepository = new UserRepository($pdo);
$bookingRepository = new BookingRepository($pdo);
$adminRepository = new AdminRepository($pdo);
$newsRepository = new NewsRepository($pdo);
$companyRepository = new CompanyRepository($pdo);
$openingHourRepository = new OpeningHourRepository($pdo);
$invoiceRepository = new InvoiceRepository($pdo);

// Services
$movieService = new MovieService(
    $movieRepository,
    $showingRepository
);

$userService = new UserService($userRepository);

$programService = new ProgramService(
    $venueRepository,
    $showingRepository
);

$bookingService = new BookingService($bookingRepository);

$adminService = new AdminService($adminRepository);

$adminGuard = new AdminGuard($adminService);

$adminShowingService = new AdminShowingService(
    $showingRepository,
    $movieRepository,
    $venueRepository
);

$newsService = new NewsService($newsRepository);

$companyService = new CompanyService($companyRepository);

$mailConfig = require __DIR__ . "/../config/mail.php";

$emailService = new EmailService($mailConfig);

$contactService = new ContactService(
    $companyService,
    $emailService
);

$openingHourService = new OpeningHourService(
    $openingHourRepository,
    $companyRepository
);

$invoiceService = new InvoiceService($invoiceRepository);

// Controllers
$homeController = new HomeController(
    $movieService,
    $newsService,
    $programService,
    $companyService,
    $openingHourService
);

$movieController = new MovieController($movieService);

$authController = new AuthController($userService);

$profileController = new ProfileController($userService);

$programController = new ProgramController($programService);

$bookingController = new BookingController($bookingService);

$adminController = new AdminController($adminService);

$adminMovieController = new AdminMovieController(
    $movieService,
    $adminGuard
);

$adminShowingController = new AdminShowingController(
    $adminShowingService,
    $adminGuard
);

$adminNewsController = new AdminNewsController(
    $newsService,
    $adminGuard
);

$newsController = new NewsController($newsService);

$adminCompanyController = new AdminCompanyController(
    $companyService,
    $adminGuard
);

$contactController = new ContactController($contactService, $companyService);

$adminOpeningHourController = new AdminOpeningHourController(
    $openingHourService,
    $adminGuard
);

$adminInvoiceController = new AdminInvoiceController(
    $invoiceService,
    $adminGuard
);

$customerInvoiceController = new CustomerInvoiceController(
    $invoiceService,
    $bookingService
);

// Load shared company details once for the footer on all public pages.
View::share([
    "footerCompany" => $companyService->getCompany(),
    "footerOpeningHours" => $openingHourService->getHours()
]);

$basePath = rtrim(
    dirname($_SERVER["SCRIPT_NAME"]),
    "/\\"
);

$router = new Router(
    $_SERVER["REQUEST_URI"],
    $_SERVER["REQUEST_METHOD"],
    $basePath
);

require __DIR__ . "/../routes/web.php";