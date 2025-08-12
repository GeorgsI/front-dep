<?php
defined('_JEXEC') or exit();

class NewsModelNews extends JModelList{

    protected function getListQuery(){
        $db = JFactory::getDbo();
        $query = $db->getQuery(true);



        $query->select('`id`,`title`,`alias`,`text`,`images`,`publish_up`' );
        $query->from('#__news');
        $query->where('`published` = 1');
        $query->order('`publish_up` DESC');
      
        return $query;

    }



}