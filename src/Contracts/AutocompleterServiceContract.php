<?php

namespace Seblhaire\Autocompleter\Contracts;

interface AutocompleterServiceContract {

    public function init($inputid, $labeltext, $url, $options = []);
}
