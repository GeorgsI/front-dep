<?php
defined('_JEXEC') or exit();
//http://joomla3sql/?option=com_news&view=news

?>
<?php if(!empty($this->items) && is_array($this->items)): ?>
    <?php foreach($this->items as $items):?>


        <div>
            <h2>

                <a href="<?php echo JRoute::_('index.php?option=com_news&view=item&id='.$items->id); ?>"><?php echo $items->title ?></a>
            </h2>


            <?php if(!empty($items->images)): ?>

                <img src= '<?php echo $items->images->image1?>' >
            <?php endif;?>

            <span> <?php echo $items->publish_up?></span>


            <p>

                <?php echo $items->text?>
            </p>
        </div>
    <?php endforeach;?>

<?php endif;?>