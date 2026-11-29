<?php

namespace App\Providers;

use App\Services\ReferenceLists;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View as ViewInstance;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->shareReferenceLists();
    }

    private function shareReferenceLists(): void
    {
        View::composer(
            ['panel.index', 'panel.addbook', 'panel.allbook', 'public.book-search'],
            fn (ViewInstance $view) => $this->fillMissing($view, [
                'categories_list' => fn (ReferenceLists $lists) => $lists->bookCategories(),
            ]),
        );

        View::composer(
            ['panel.index', 'panel.students', 'panel.approval', 'public.registration'],
            fn (ViewInstance $view) => $this->fillMissing($view, [
                'branch_list' => fn (ReferenceLists $lists) => $lists->branches(),
                'student_categories_list' => fn (ReferenceLists $lists) => $lists->studentCategories(),
            ]),
        );
    }

    private function fillMissing(ViewInstance $view, array $lists): void
    {
        foreach ($lists as $name => $query) {
            if (! $view->offsetExists($name)) {
                $view->with($name, $query(app(ReferenceLists::class)));
            }
        }
    }
}
