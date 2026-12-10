<?php

namespace Seblhaire\Autocompleter\Services;

use Seblhaire\Autocompleter\Classes\Autocompleter;
use Seblhaire\Autocompleter\Contracts\AutocompleterServiceContract;

final class AutocompleterService implements AutocompleterServiceContract {

    public function init($inputid, $labeltext, $url, $options = []) {
        return new Autocompleter($inputid, $labeltext, $url, $options);
    }
}
