<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Custom;
use App\Models\FAQ;
use App\Models\HomePage;
use App\Models\NoticeBoard;

use App\Models\Page;

use App\Models\Support;
use App\Models\User;
use Carbon\Carbon;

use App\Models\Category;
use App\Models\Document;
use App\Models\Reminder;
use App\Models\SubCategory;

class HomeController extends Controller
{
  public function index()
  {
    if (\Auth::check()) {
      if (\Auth::user()->type == 'admin') {
        $result['totalStaff'] = User::where('type', 'employee')->count();
        $result['totalClients'] = User::where('type', 'client')->count();
        $result['totalUser'] = User::count();
        $result['totalDocument'] = Document::count();
        $result['totalDocuments'] = Document::count();
        $result['totalCategory'] = Category::count();
        $result['totalCategories'] = Category::count();
        $result['todayDocument'] = Document::whereDate('created_at', Carbon::today())->count();
        $result['totalReminder'] = Reminder::count();
        $result['todayReminder'] = Reminder::whereDate('date', Carbon::today())->count();
        $result['totalNote'] = NoticeBoard::count();
        $result['totalContact'] = Contact::count();
        $result['documentByCategory'] = $this->documentByCategory();
        $result['documentBySubCategory'] = $this->documentBySubCategory();
        $result['settings'] = settings();

        $Reminders = Reminder::get();
        $eventData = [];
        foreach ($Reminders as $item) {
          $event = [
            'title' => $item->subject,
            'start' => $item->date,
            'time'  => timeFormat($item->time),
            'urls' =>  '<a class="avtar avtar-xs btn-link-warning text-warning customModal" data-size="lg"
                              data-bs-toggle="tooltip"
                              data-bs-original-title="'.__('Show').'" href="#!"
                              data-title="'.__('Details').'"
                              data-url="'.route('reminder.show', $item->id).'"> <i
                                data-feather="eye"></i></a>',
          ];
          $eventData[] = $event;
        }

        return view('dashboard.index', compact('result', 'eventData'));
      } else {
        $result['totalUser'] = User::count();
        $result['totalDocument'] = Document::count();
        $result['todayDocument'] = Document::whereDate('created_at', Carbon::today())->count();
        $result['totalCategory'] = Category::count();
        $result['totalReminder'] = Reminder::count();
        $result['todayReminder'] = Reminder::whereDate('date', Carbon::today())->count();
        $result['totalContact'] = Contact::count();
        $result['documentByCategory'] = $this->documentByCategory();
        $result['documentBySubCategory'] = $this->documentBySubCategory();
        $result['settings'] = settings();
        $Reminders = Reminder::get();

        $eventData = [];
        foreach ($Reminders as $item) {

          $event = [
            'title' => $item->subject,
            'start' => $item->date,
            'time'  => timeFormat($item->time),
            'urls' =>  '<a class="avtar avtar-xs btn-link-warning text-warning customModal" data-size="lg"
                              data-bs-toggle="tooltip"
                              data-bs-original-title="'.__('Show').'" href="#!"
                              data-title="'.__('Details').'"
                              data-url="'.route('reminder.show', $item->id).'"> <i
                                data-feather="eye"></i></a>',

          ];
          $eventData[] = $event;
        }
        return view('dashboard.index', compact('result', 'eventData'));
      }
    } else {
      if (!file_exists(setup())) {
        header('location:install');
        die;
      } else {

        $landingPage = getSettingsValByName('landing_page');
        if ($landingPage == 'on') {
          $subscriptions = Subscription::OrderBy('id', 'desc')->get();
          $menus = Page::where('enabled', 1)->get();
          $FAQs = FAQ::where('enabled', 1)->get();
          return view('layouts.landing', compact('subscriptions', 'menus', 'FAQs'));
        } else {
          return redirect()->route('login');
        }
      }
    }
  }


  public function documentByCategory()
  {
    $categories = Category::get();
    $documents = [];
    $cat = [];
    foreach ($categories as $category) {
      $documents[] = Document::where('category_id', $category->id)->count();
      $cat[] = $category->title;
    }
    $result['data'] = $documents;
    $result['category'] = $cat;
    return $result;
  }
  public function documentBySubCategory()
  {
    $categories = SubCategory::get();
    $documents = [];
    $cat = [];
    foreach ($categories as $category) {
      $documents[] = Document::where('sub_category_id', $category->id)->count();
      $cat[] = $category->title;
    }
    $result['data'] = $documents;
    $result['category'] = $cat;
    return $result;
  }
}
