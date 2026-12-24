<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\AuthorRightsController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\LegalCaseController;
use App\Http\Controllers\Page\PageController;
use App\Http\Controllers\PriceOfferController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SitemapController;
use App\Http\Middleware\SetLocale;
use Illuminate\Support\Facades\Route;

Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
Route::redirect('/author', '/avtor', 301);
Route::redirect('/en/author', '/en/avtor', 301);
Route::redirect('/page/o-nas', '/about', 301);
Route::redirect('/en/page/o-nas', '/en/about', 301);

$publicRoutes = function (): void {
    Route::get('/', [IndexController::class, 'index'])->name('home');
    Route::get('/contacts', [ContactController::class, 'index'])->name('contacts.index');
    Route::get('/prices', [PriceOfferController::class, 'index'])->name('prices.index');
    Route::get('/about', [AboutController::class, 'index'])->name('about.index');
    Route::get('/avtor', [AuthorRightsController::class, 'index'])->name('author-rights.index');
    Route::get('/avtor/{section}', [AuthorRightsController::class, 'show'])->name('author-rights.show');
    Route::get('/avtor/{section}/{subsection}', [AuthorRightsController::class, 'subsection'])->name('author-rights.subsection');
    Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
    Route::get('/services/{slug}', [ServiceController::class, 'show'])->name('services.show');
    Route::get('/company/{company}', [CompanyController::class, 'show'])->middleware('throttle:30,1')->name('company.show');
    Route::get('/cases', [LegalCaseController::class, 'index'])->name('cases.index');
    Route::get('/cases/{slug}', [LegalCaseController::class, 'show'])->name('cases.show');
    Route::get('/page/{slug}', [PageController::class, 'index'])->name('page');
};

Route::middleware(SetLocale::class.':ru')->group($publicRoutes);
Route::prefix('en')->as('en.')->middleware(SetLocale::class.':en')->group($publicRoutes);
