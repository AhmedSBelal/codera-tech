<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class DataTable extends Component
{


    public string $tableId;
    public string $emptyTitle;
    public string $emptySubtitle;
    public int    $emptyColspan;
    public bool   $showCheckboxes;
    public bool   $hasRows;
    public string $selectedText;

    /** Ensures unique IDs when multiple tables exist on the same page */
    private static int $counter = 0;

    /**
     * Create a new component instance.
     */
    public function __construct(
        string $id              = '',
        string $emptyTitle      = '',
        string $emptySubtitle   = '',
        int    $emptyColspan    = 9,
        bool   $showCheckboxes  = true,
        bool   $hasRows         = true,
        string $selectedText    = '',
    )
    {
        self::$counter++;
 
        $this->tableId        = $id ?: 'dt_' . self::$counter;
        $this->emptyTitle     = $emptyTitle;
        $this->emptySubtitle  = $emptySubtitle;
        $this->emptyColspan   = $emptyColspan;
        $this->showCheckboxes = $showCheckboxes;
        $this->hasRows        = $hasRows;
        $this->selectedText   = $selectedText ?: __('Selected');
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.data-table');
    }
}
