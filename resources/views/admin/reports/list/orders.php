<?php
for ($day=1; $day <=31; $day++){ ?>
<tr>
   <td align="center"><?=$day?></td>
   <?php for( $month=1; $month<=12; $month++ ){ ?>
     <td align="center">
        <?php echo dayOrders($day,$month,$year,$type,["services"=>$services,"status"=>$statuses]); ?>
     </td>
   <?php } ?>
</tr>
<?php } ?>
<tr>
  <td align="center"><b>Total: </b></td>
  <?php for( $month=1; $month<=12; $month++ ){ ?>
    <td align="center">
      <b>  <?php echo monthOrders($month,$year,$type,["services"=>$services,"status"=>$statuses]); ?> </b>
    </td>
  <?php } ?>
</tr>
