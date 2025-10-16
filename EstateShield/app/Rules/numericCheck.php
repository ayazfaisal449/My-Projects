<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

class numericCheck implements Rule
{
    /**
     * Create a new rule instance.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Determine if the validation rule passes.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @return bool
     */
    public function passes($attribute, $value)
    {

        // Remove commas from the value
        $numericValue = str_replace(',', '',$value);
        // Check if the resulting value is numeric
    //   dd($numericValue);

        return is_numeric($numericValue);
    }

    

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return 'The :attribute must be a numeric value with optional commas.';
    }
}
