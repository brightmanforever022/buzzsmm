
<?php for ($day=1; $day <=31; $day++){ ?>
 <tr>
    <td align="center"><?=$day?></td>
    <?php for( $month=1; $month<=12; $month++ ){ ?>
      <td align="center">
         <?php echo dayCharge($day,$month,$year,["services"=>$services,"status"=>$statuses]); ?>
      </td>
    <?php }; ?>
 </tr>
<?php }; ?>
<tr>
    <?php $grossProfit = []; ?>
 <td align="center"><b>Gross Profit: </b></td>
 <?php for( $month=1; $month<=12; $month++ ){ ?>
   <td align="center">
     <b>  <?php $grossProfit[$month] =  monthCharge($month,$year,["services"=>$services,"status"=>$statuses]);
     echo  $grossProfit[$month]; ?> </b>
   </td>
 <?php } ?>
</tr>
<tr>
      <?php $apiCharge = []; ?>
 <td align="center"><b>Api Charge </b></td>
 <?php for( $month=1; $month<=12; $month++ ){ ?>
   <td align="center">
      
     <b>  <?php $apiCharge[$month] = ApimonthChargeNet($month,$year,["services"=>$services,"status"=>$statuses]);
     echo  $apiCharge[$month]; ?> </b>
   </td>
 <?php } ?>

</tr>
<tr>
 <td align="center"><b>Net Profit: </b></td>
 <?php for( $month=1; $month<=12; $month++ ){ ?>
   <td align="center">
    <b><?php 
    $currency = current_currency();
    $currencySymbol = $currency->currency_symbol;
    $gross = isset($grossProfit[$month]) ? (float) str_replace([$currencySymbol, ','], '', $grossProfit[$month]) : 0;
    $api = isset($apiCharge[$month]) ? (float) str_replace([$currencySymbol, ','], '', $apiCharge[$month]) : 0;
    echo $currencySymbol . number_format($gross - $api, 2); ?> </b>

   </td>
   <?php } ?>
</tr>
