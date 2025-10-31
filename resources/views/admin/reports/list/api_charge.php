

<?php for ($day=1; $day <=31; $day++){ ?>
 <tr>
    <td align="center"><?=$day?></td>
    <?php for( $month=1; $month<=12; $month++ ){ ?>
      <td align="center">
         <?php echo dayApiCharge($day,$month,$year,["services"=>$services,"status"=>$statuses]); ?>
      </td>
    <?php }; ?>
 </tr>
<?php }; ?>
<tr>
 <td align="center"><b>Gross Profit: </b></td>
 <?php for( $month=1; $month<=12; $month++ ){ ?>
   <td align="center">
     <b>  <?php echo dayApiCharge($month,$year,["services"=>$services,"status"=>$statuses]); ?> </b>
   </td>
 <?php } ?>
</tr>
<tr>
 <td align="center"><b>Api Charge </b></td>
 <?php for( $month=1; $month<=12; $month++ ){ ?>
   <td align="center">
     <b>  <?php echo ApimonthChargeNet($month,$year,["services"=>$services,"status"=>$statuses]); ?> </b>
   </td>
 <?php } ?>

</tr>
<tr>
 <td align="center"><b>Net Profit: </b></td>
 <?php for( $month=1; $month<=12; $month++ ){ ?>
   <td align="center">
     <b>  <?php echo monthChargeNet($month,$year,["services"=>$services,"status"=>$statuses]); ?> </b>
   </td>
 <?php } ?>

</tr>
