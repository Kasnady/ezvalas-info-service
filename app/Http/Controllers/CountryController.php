<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Statics\ResponseCode;
use App\Traits\ApiResponser;
use Illuminate\Http\Request;

class CountryController extends Controller
{
    use ApiResponser;

	/**
	 * Create a new controller instance.
	 *
	 * @return void
	 */
	public function __construct()
	{
		//
	}

	/**
	 * Get Country List
	 * @param String  $sortBy   Default will be name
	 * @param String  $sortType Default will be ASC
	 */
	public function getList($sortBy='name', $sortType='ASC')
	{
		$countries = Country::orderBy($sortBy, $sortType)->get();

		return $this->successResponse($countries, ResponseCode::GET_COUNTRIES_SUCCESS);
	}
}
