<?php for ($day=1; $day <=31; $day++){ ?>
<tr>
   <td align="center"><?=$day?></td>
   <?php for( $month=1; $month<=12; $month++ ){ ?>
     <td align="center">
        <?php echo dayTickets($day,$month,$year,$type); ?>
     </td>
   <?php } ?>
</tr>
<?php } ?>
<tr>
  <td align="center"><b>Total: </b></td>
  <?php for( $month=1; $month<=12; $month++ ){ ?>
    <td align="center">
      <b>  <?php echo monthTickets($month,$year,$type); ?> </b>
    </td>
  <?php } ?>
</tr>