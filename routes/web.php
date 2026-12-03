<?php

use App\Livewire\Frontend\DiscoverRgu\AboutTheUniversity\Footprints;
use App\Livewire\Frontend\DiscoverRgu\AboutTheUniversity\Preface;
use App\Livewire\Frontend\DiscoverRgu\AboutTheUniversity\VirtualTour;
use App\Livewire\Frontend\DiscoverRgu\AboutTheUniversity\VisionMission;
use App\Livewire\Frontend\DiscoverRgu\LeadershipGovernance\AdvisoryLeadership;
use App\Livewire\Frontend\DiscoverRgu\LeadershipGovernance\ChiefVigilanceOfficer;
use App\Livewire\Frontend\DiscoverRgu\LeadershipGovernance\Deans;
use App\Livewire\Frontend\DiscoverRgu\LeadershipGovernance\GoverningBody;
use App\Livewire\Frontend\DiscoverRgu\LeadershipGovernance\Leadership;
use App\Livewire\Home;
use Illuminate\Support\Facades\Route;

Route::get('/', Home::class)->name('home');

/*
|--------------------------------------------------------------------------
| Discover RGU — About The University
|--------------------------------------------------------------------------
*/
Route::get('/preface', Preface::class)->name('preface');
Route::get('/vision-mission', VisionMission::class)->name('vision-mission');
Route::get('/footprints', Footprints::class)->name('footprints');
Route::get('/360-tour', VirtualTour::class)->name('virtual-tour');

/*
|--------------------------------------------------------------------------
| Discover RGU — Leadership & Governance
|--------------------------------------------------------------------------
*/
Route::get('/leadership', Leadership::class)->name('leadership');
Route::get('/advisory-leadership', AdvisoryLeadership::class)->name('advisory-leadership');
Route::get('/chief-vigilance-officer', ChiefVigilanceOfficer::class)->name('chief-vigilance-officer');
Route::get('/deans', Deans::class)->name('deans');
Route::get('/governing-body', GoverningBody::class)->name('governing-body');
