<?php

namespace Seblhaire\Autocompleter\Contracts;

use Seblhaire\Autocompleter\Classes\Autocompleter;

interface AutocompleterServiceContract {

    public function init(string $inputid, string $labeltext, string $url, array $options = []): Autocompleter {
}
