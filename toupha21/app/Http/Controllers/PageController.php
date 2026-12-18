<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HomeCard;

class PageController extends Controller
{
    public function home()
    {
        $pillars = HomeCard::section('pillar')->get();
        $diaries = HomeCard::section('diary')->get();
        $keychainsCards = HomeCard::section('keychain_card')->get();
        $combos = HomeCard::section('combo')->get();
        $pastWorks = HomeCard::section('past_work')->get();
        $clients = HomeCard::section('client')->get();
        $testimonials = HomeCard::section('testimonial')->get();
        $team = HomeCard::section('team')->get();

        return view('index', compact(
            'pillars',
            'diaries',
            'keychainsCards',
            'combos',
            'pastWorks',
            'clients',
            'testimonials',
            'team'
        ));
    }

    public function diaries()
    {
        if (!view()->exists('diaries')) {
            return redirect('/');
        }

        $diaries = \App\Models\Diary::active()->get();
        $combos = HomeCard::section('combo')->get();

        return view('diaries', compact('diaries', 'combos'));
    }

    public function keychains()
    {
        if (!view()->exists('keychains')) {
            return redirect('/');
        }

        $keychains = \App\Models\Keychain::active()->get();
        $combos = HomeCard::section('combo')->get();

        return view('keychains', compact('keychains', 'combos'));
    }

    public function cardHolders()
    {
        if (!view()->exists('card-holders')) {
            return redirect('/');
        }

        $cardHolders = \App\Models\CardHolder::active()->get();
        $combos = HomeCard::section('combo')->get();

        return view('card-holders', compact('cardHolders', 'combos'));
    }

    public function corporate()
    {
        if (!view()->exists('corporate')) {
            return redirect('/');
        }

        $pillars = HomeCard::section('pillar')->get();
        $combos = HomeCard::section('combo')->get();
        $diaries = \App\Models\Diary::active()->get();
        $cardHolders = \App\Models\CardHolder::active()->get();
        $clients = HomeCard::section('client')->get();

        return view('corporate', compact('pillars', 'combos', 'diaries', 'cardHolders', 'clients'));
    }

    public function cakes()
    {
        return view()->exists('cakes') ? view('cakes') : redirect('/');
    }

    public function about()
    {
        $team = HomeCard::section('team')->get();
        $clients = HomeCard::section('client')->get();
        return view()->exists('about') ? view('about', compact('team', 'clients')) : redirect('/');
    }

    public function contact()
    {
        return view()->exists('contact') ? view('contact') : redirect('/');
    }

    public function curated()
    {
        return view()->exists('curated') ? view('curated') : redirect('/');
    }

    public function acrylicProducts()
    {
        return view()->exists('acrylic-products') ? view('acrylic-products') : redirect('/');
    }

    public function badges()
    {
        return view()->exists('badges') ? view('badges') : redirect('/');
    }

    public function bestSellers()
    {
        return view()->exists('best-sellers') ? view('best-sellers') : redirect('/');
    }

    public function bottlesTumblers()
    {
        return view()->exists('bottles-tumblers') ? view('bottles-tumblers') : redirect('/');
    }

    public function celebrityHampers()
    {
        return view()->exists('celebrity-hampers') ? view('celebrity-hampers') : redirect('/');
    }

    public function chocolates()
    {
        return view()->exists('chocolates') ? view('chocolates') : redirect('/');
    }

    public function clientGifting()
    {
        return view()->exists('client-gifting') ? view('client-gifting') : redirect('/');
    }

    public function customPackaging()
    {
        return view()->exists('custom-packaging') ? view('custom-packaging') : redirect('/');
    }

    public function displayStands()
    {
        return view()->exists('display-stands') ? view('display-stands') : redirect('/');
    }

    public function employeeAppreciation()
    {
        return view()->exists('employee-appreciation') ? view('employee-appreciation') : redirect('/');
    }

    public function employeeGifts()
    {
        return view()->exists('employee-gifts') ? view('employee-gifts') : redirect('/');
    }

    public function faq()
    {
        return view()->exists('faq') ? view('faq') : redirect('/');
    }

    public function flowers()
    {
        return view()->exists('flowers') ? view('flowers') : redirect('/');
    }

    public function germany()
    {
        return view()->exists('germany') ? view('germany') : redirect('/');
    }

    public function hampers()
    {
        return view()->exists('hampers') ? view('hampers') : redirect('/');
    }

    public function juteBags()
    {
        return view()->exists('jute-bags') ? view('jute-bags') : redirect('/');
    }

    public function weddingEventGifts()
    {
        return view()->exists('wedding-event-gifts') ? view('wedding-event-gifts') : redirect('/');
    }

    public function woodenProducts()
    {
        return view()->exists('wooden-products') ? view('wooden-products') : redirect('/');
    }
}
