<?php

class PageView{

    public function inicio(){
        require_once 'templates/inicio.phtml';
    }
    
    public function contacto(){
        require_once 'templates/contacto.phtml';
    }
    
    public function servicios(){
        require_once 'templates/servicios.phtml';
    }
    
    public function page404(){
        require_once 'templates/page404.phtml';
        
    }
    public function page403(){
        require_once 'templates/page403.phtml';
        
    }
}