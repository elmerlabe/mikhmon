<?php
/*
 *  Copyright (C) 2018 Laksamadi Guko.
 *
 *  This program is free software; you can redistribute it and/or modify
 *  it under the terms of the GNU General Public License as published by
 *  the Free Software Foundation; either version 2 of the License, or
 *  (at your option) any later version.
 *
 *  This program is distributed in the hope that it will be useful,
 *  but WITHOUT ANY WARRANTY; without even the implied warranty of
 *  MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 *  GNU General Public License for more details.
 *
 *  You should have received a copy of the GNU General Public License
 *  along with this program.  If not, see <http://www.gnu.org/licenses/>.
 */

// hide all error
error_reporting(0);

if (!isset($_SESSION["mikhmon"])) {
  header("Location:../admin.php?id=login");
} else {

  $getsecrets = $API->comm("/ppp/secret/print");
  $TotalReg = count($getsecrets);

  $countsecrets = $API->comm("/ppp/secret/print", array(
    "count-only" => ""
  ));
}
?>

<div class="row">
<div class="col-12">
<div class="card">
<div class="card-header">
    <h3><i class="fa fa-key"></i> <?= $_ppp_secrets ?>
      <span style="font-size: 14px">
        <?php
        if ($countsecrets == 0) {
          echo "<script>window.location='./?ppp=secrets&session=" . $session . "</script>";
        } ?>
         &nbsp; | &nbsp; <a href="./?ppp=addsecret&session=<?= $session; ?>" title="Add Secret"><i class="fa fa-plus"></i> <?= $_add ?></a>
        </span>  &nbsp;
        <small id="loader" style="display: none;" ><i><i class='fa fa-circle-o-notch fa-spin'></i> <?= $_processing ?> </i></small>
    </h3>

</div>
<div class="card-body">
  <div class="row">
   <div class="col-12 pd-t-5 pd-b-5">
  <div class="input-group">
    <div class="input-group-4 col-box-4">
      <input id="filterTable" type="text" style="padding:5.8px;" class="group-item group-item-l" placeholder="<?= $_search ?>">
    </div>
  </div>
  </div>
</div>
<div class="overflow mr-t-10 box-bordered" style="max-height: 75vh">
<table id="dataTable" class="table table-bordered table-hover text-nowrap">
  <thead>
  <tr>
    <th style="min-width:50px;" class="align-middle text-center" id="csecret"><?= $countsecrets; ?></th>
    <th class="pointer" title="Click to sort"><i class="fa fa-sort"></i> <?= $_name ?></th>
    <th class="pointer" title="Click to sort"><i class="fa fa-sort"></i> Service</th>
    <th class="pointer" title="Click to sort"><i class="fa fa-sort"></i> <?= $_profile ?></th>
    <th class="pointer" title="Click to sort"><i class="fa fa-sort"></i> Local Address</th>
    <th class="pointer" title="Click to sort"><i class="fa fa-sort"></i> Remote Address</th>
    <th class="pointer" title="Click to sort"><i class="fa fa-sort"></i> <?= $_comment ?></th>
    </tr>
  </thead>
  <tbody id="tbody">
<?php
for ($i = 0; $i < $TotalReg; $i++) {
  $secretdetails = $getsecrets[$i];
  $sid = $secretdetails['.id'];
  $sname = $secretdetails['name'];
  $sservice = $secretdetails['service'];
  $sprofile = $secretdetails['profile'];
  $slocaladdr = $secretdetails['local-address'];
  $sremoteaddr = $secretdetails['remote-address'];
  $scomment = $secretdetails['comment'];
  $sdisabled = $secretdetails['disabled'];

  echo "<tr>";
  ?>
  <td style='text-align:center;'>  <i class='fa fa-minus-square text-danger pointer' onclick="if(confirm('Are you sure to delete secret (<?= $sname; ?>)?')){loadpage('./?removesecr=<?= $sid; ?>&session=<?= $session; ?>')}else{}" title='Remove <?= $sname; ?>'></i>&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp
  <?php
  if ($sdisabled == "true") {
    $uriprocess = "'./?enable-pppsecret=" . $sid . "&session=" . $session."'";
    echo '<span class="text-warning pointer" title="Enable Secret ' . $sname . '"  onclick="loadpage('.$uriprocess.')"><i class="fa fa-lock "></i></span></td>';
  } else {
    $uriprocess = "'./?disable-pppsecret=" . $sid . "&session=" . $session."'";
    echo '<span class="pointer" title="Disable Secret ' . $sname . '"  onclick="loadpage('.$uriprocess.')"><i class="fa fa-unlock "></i></span></td>';
  }
  echo "<td><a title='Open Secret " . $sname . "' href=./?secret=" . $sid . "&session=" . $session . "><i class='fa fa-edit'></i> " . $sname . " </a></td>";
  echo "<td>" . $sservice . "</td>";
  echo "<td>" . $sprofile . "</td>";
  echo "<td>" . $slocaladdr . "</td>";
  echo "<td>" . $sremoteaddr . "</td>";
  echo "<td>" . $scomment . "</td>";
  echo "</tr>";
}
?>
  </tbody>
</table>
</div>
</div>
</div>
</div>
</div>
