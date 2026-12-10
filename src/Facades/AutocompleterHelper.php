<?php

namespace Seblhaire\Autocompleter\Facades;

use Illuminate\Support\Facades\Facade;

final class AutocompleterHelper extends Facade {

    /**
     * Builds a facade
     *
     * @return [type] [description]
     */
    protected static function getFacadeAccessor() {
        return 'AutocompleterService';
    }
}
