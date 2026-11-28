<?php

namespace App\Http\Controllers;

class BaseController extends Controller {

        protected  $filter_params = array();
        
        protected  $sort_params = array();

        /* 
         * Apply pagination based on Get parameters to index queries
         */
        protected function paginateQuery(&$query) {
            $start = 0;
            $limit = 30;
            if(request()->filled('offset')) {
                $start = intval(request()->input('offset'));
            }
            if(request()->filled('limit')) {
                $limit = intval(request()->input('limit'));
            }
            $query->skip($start)->take($limit);
        }
        
        /* 
         * Apply filters based on Get parameters to index queries
         */
        protected function filterQuery(&$query) {
            foreach($this->filter_params as $filter) {
               if(request()->filled($filter)) {
                   $val = request()->input($filter);
                   $query->where($filter, '=', $val);
               }
           }
        }
         
        protected function sortQuery(&$query) {
            if(request()->filled('sorts')) {
                $sorts = explode(",", request()->input('sorts'));
                foreach($sorts as $sort) {
                    $param = explode(':', $sort);
                    if(in_array($param[0], $this->sort_params)) {
                        if(isset($param[1]) && strtolower($param[1])=='desc') {
                            $query->orderBy($param[0], 'desc');
                        } else {
                            $query->orderBy($param[0], 'asc');
                        }
                    }
                }
            }
        }

}
