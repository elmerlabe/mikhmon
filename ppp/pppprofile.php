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

  $getprofile = $API->comm("/ppp/profile/print");
  $TotalReg = count($getprofile);

  $countprofile = $API->comm("/ppp/profile/print", array(
    "count-only" => ""
  ));
}
?>

<div class="row">
<div class="col-12">
<div class="card">
<div class="card-header">
    <h3><i class="fa fa-pie-chart"></i> <?= $_ppp_profiles ?>
      <span style="font-size: 14px">
        <?php
        if ($countprofile == 0) {
          echo "<script>window.location='./?ppp=profiles&session=" . $session . "</script>";
        } ?>
         &nbsp; | &nbsp; <a href="./?ppp=add-profile&session=<?= $session; ?>" title="Add Profile"><i class="fa fa-plus"></i> <?= $_add ?></a>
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
    <th style="min-width:50px;" class="align-middle text-center" id="cprofile"><?= $countprofile; ?></th>
    <th class="pointer" title="Click to sort"><i class="fa fa-sort"></i> <?= $_name ?></th>
    <th class="pointer" title="Click to sort"><i class="fa fa-sort"></i> Local Address</th>
    <th class="pointer" title="Click to sort"><i class="fa fa-sort"></i> Remote Address</th>
    <th class="pointer" title="Click to sort"><i class="fa fa-sort"></i> Rate Limit</th>
    <th class="pointer" title="Click to sort"><i class="fa fa-sort"></i> Session Timeout</th>
    <th class="pointer" title="Click to sort"><i class="fa fa-sort"></i> Only One</th>
    </tr>
  </thead>
  <tbody id="tbody">
<?php
for ($i = 0; $i < $TotalReg; $i++) {
  $profiledetails = $getprofile[$i];
  $pid = $profiledetails['.id'];
  $pname = $profiledetails['name'];
  $plocaladdr = $profiledetails['local-address'];
  $premoteaddr = $profiledetails['remote-address'];
  $pratelimit = $profiledetails['rate-limit'];
  $psessiontimeout = $profiledetails['session-timeout'];
  $ponlyone = $profiledetails['only-one'];

  echo "<tr>";
  ?>
  <td style='text-align:center;'>  <i class='fa fa-minus-square text-danger pointer' onclick="if(confirm('Are you sure to delete profile (<?= $pname; ?>)?')){loadpage('./?removepprofile=<?= $pid; ?>&session=<?= $session; ?>')}else{}" title='Remove <?= $pname; ?>'></i>
  <?php
  echo "<td><a title='Open Profile " . $pname . "' href=./?ppp=edit-profile&name=" . $pid . "&session=" . $session . "><i class='fa fa-edit'></i> " . $pname . " </a></td>";
  echo "<td>" . $plocaladdr . "</td>";
  echo "<td>" . $premoteaddr . "</td>";
  echo "<td>" . $pratelimit . "</td>";
  echo "<td>" . $psessiontimeout . "</td>";
  echo "<td>" . $ponlyone . "</td>";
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
