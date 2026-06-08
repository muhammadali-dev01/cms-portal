<?php
$widgetDefaults['grid'] = function($base) {
    return array_merge($base, [
        'columns'      => 2,
        'columnWidths' => ['1fr', '1fr'],   // array, one entry per column
        'gap'          => 24,
        'rowGap'       => 24,
        'alignItems'   => 'stretch',
        'cells'        => [[], []],
        'showColBorder'=> false,
        'colBorderColor'=> '#e2e8f0',
        'desktopCols'  => 2,
        'tabletCols'   => 1,
        'mobileCols'   => 1,
        'minHeight'    => 120,
        'equalHeight'  => true,
    ]);
};
