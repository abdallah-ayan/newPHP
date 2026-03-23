<?php view("layout.header" , ["title" => "home"])?>

<h1>
</h1>
<form method="post" class="m-3" action="<?= url('users12') ?>">
    <input type="text" name='username'>
    <input type="text" name='_method'>
    <button type="submit" class="btn btn-success">btn</button>
</form>

<a  href="<?php echo url("storage/images/1.jpeg") ?>" class="m-3">Download image</a>
<?php /* ?>
<?php $x=10; ?>
<?php if($x>10): ?>
<?php endif; ?>

<?php foreach([1,2,3] as $ele): ?>
<p><?=  $ele ?></p>
<?php endforeach; ?> 
<?php */ ?>


<form action="<?php echo url("upload") ?>" method="post" enctype="multipart/form-data" >
    
    <input type="text" name="email" value="<?= get_old_values("email") ?>" placeholder="email" class="form-control m-3" /> 
    <?= get_error("email") ?>
    <input type="text" name="mobile"  value="<?= get_old_values("mobile") ?>"  placeholder="phone ..." class="form-control m-3" />
    <?= get_error("mobile") ?>
    <input type="text" name="address" placeholder="address ..."  value="<?= get_old_values("address") ?>"  class="form-control m-3" />
    <?= get_error("address") ?>


    <!-- <input type="file" name="image" class="form-control"/> -->
    <input hidden type="text" name="_method" value="post" />
    <input type="submit" class="btn btn-success m-3" value="send" />
</form>


<?php view("layout.footer") ?>