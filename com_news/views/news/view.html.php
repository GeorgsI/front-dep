<?php
defined('_JEXEC') or exit();

class NewsViewNews extends JViewLegacy{

    protected $items;

    protected $pagination;



    function display($tmp = null){
       
       
        $this->items = $this->get('Items');
        $this->pagination = $this->get('Pagination');
       


        foreach($this->items as $item){
            $item->images = json_decode($item->images);
        }

        print_r($this->items);


        parent::display($tmp);

    } 

}