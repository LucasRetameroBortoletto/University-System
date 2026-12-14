<?php 


class errorController extends Controller
{

    public function error_db()
    {
        $this->carregarTemplate('/error/error_db');
    }

}