<?php

namespace App\Livewire;

use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use Livewire\Component;

class LanguageSwitcher extends Component
{
    public $currentLocale;

    public function mount()
    {
        $this->currentLocale = App::getLocale();
    }

    public function changeLocale($locale)
    {
        if (! in_array($locale, ['de_DE', 'en', 'es_ES', 'fr_FR', 'nl_NL', 'pl_PL', 'pt_BR'])) {
            return;
        }

        Session::put('locale', $locale);
        Session::save();
        App::setLocale($locale);

        if (auth()->check()) {
            try {
                auth()->user()->update(['locale' => $locale]);
            } catch (\Throwable $e) {
                report($e);
            }
        }

        return $this->redirect(url()->previous());
    }

    public function render()
    {
        return view('livewire.language-switcher');
    }
}
