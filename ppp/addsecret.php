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
session_start();
// hide all error
error_reporting(0);
if (!isset($_SESSION["mikhmon"])) {
  header("Location:../admin.php?id=login");
} else {

  // Verify required variables are set by index.php
  if (!isset($API) || !isset($session)) {
    header("Location:./index.php");
    exit();
  }

  $getprofile = $API->comm("/ppp/profile/print");

  if (isset($_POST['name'])) {
    $name = ($_POST['name']);
    $password = ($_POST['pass']);
    $service = ($_POST['service']);
    $profile = ($_POST['profile']);
    $localaddr = ($_POST['localaddr']);
    $remoteaddr = ($_POST['remoteaddr']);
    $comment = ($_POST['comment']);

    $API->comm("/ppp/secret/add", array(
      "name" => "$name",
      "password" => "$password",
      "service" => "$service",
      "profile" => "$profile",
      "local-address" => "$localaddr",
      "remote-address" => "$remoteaddr",
      "comment" => "$comment",
    ));
    $getsecret = $API->comm("/ppp/secret/print", array(
      "?name" => "$name",
    ));
    $sid = $getsecret[0]['.id'];
    echo "<script>window.location='./?secret=" . $sid . "&session=" . $session . "'</script>";
  }
}
?>
<script>
  function PassSecret(){
    var x = document.getElementById('passSecret');
    if (x.type === 'password') {
    x.type = 'text';
    } else {
    x.type = 'password';
    }}
</script>
<div class="row">
<div class="col-8">
<div class="card box-bordered">
  <div class="card-header">
  <h3><i class="fa fa-plus"></i> <?= $_add ?> <?= $_ppp_secrets ?> <small id="loader" style="display: none;" ><i><i class='fa fa-circle-o-notch fa-spin'></i> <?= $_processing ?> </i></small></h3>
  </div>
  <div class="card-body">
<form autocomplete="off" method="post" action="">
  <div>
    <a class='btn bg-warning' href='./?ppp=secrets&session=<?= $session; ?>'> <i class='fa fa-close'></i> <?= $_close ?></a>
    <button type="submit" onclick="loader()" class="btn bg-primary" name="save"><i class="fa fa-save"></i> <?= $_save ?></button>
  </div>

<table class="table">
  <tr>
    <td class="align-middle" ><?= $_name ?></td><td><input class="form-control" type="text" autocomplete="off" name="name" value="" required="1" autofocus></td>
  </tr>
  <tr>
    <td class="align-middle"><?= $_password ?></td><td>
        <div class="input-group">
          <div class="input-group-11 col-box-10">
            <input class="group-item group-item-l" id="passSecret" type="password" name="pass" autocomplete="new-password" value="" required="1">
          </div>
            <div class="input-group-1 col-box-2">
              <div class="group-item group-item-r pd-2p5 text-center">
              <input title="Show/Hide Password" type="checkbox" onclick="PassSecret()">
            </div>
            </div>
        </div>
	</td>
  </tr>
  <tr>
    <td class="align-middle">Service</td><td>
		<select class="form-control" name="service" required="1">
			<option value="any">any</option>
			<option value="pppoe">pppoe</option>
			<option value="pptp">pptp</option>
			<option value="l2tp">l2tp</option>
			<option value="sstp">sstp</option>
			<option value="ovpn">ovpn</option>
		</select>
	</td>
  </tr>
  <tr>
    <td class="align-middle"><?= $_profile ?></td><td>
		<select class="form-control" name="profile">
			<option value=""></option>
			<?php $TotalReg = count($getprofile);
    for ($i = 0; $i < $TotalReg; $i++) {
      echo "<option>" . $getprofile[$i]['name'] . "</option>";
    }
    ?>
		</select>
	</td>
  </tr>
  <tr>
    <td class="align-middle">Local Address</td><td><input class="form-control" type="text" autocomplete="off" name="localaddr" value=""></td>
  </tr>
  <tr>
    <td class="align-middle">Remote Address</td><td><input class="form-control" type="text" autocomplete="off" name="remoteaddr" value=""></td>
  </tr>
  <tr>
    <td class="align-middle"><?= $_comment ?></td><td><input class="form-control" type="text" autocomplete="off" name="comment" value=""></td>
  </tr>
</table>
</form>
</div>
</div>
</div>
<div class="col-4">
  <div class="card">
    <div class="card-header">
      <h3><i class="fa fa-book"></i> <?= $_readme ?></h3>
    </div>
    <div class="card-body">
<table>
   <tr>
    <td colspan="2">
    <p style="padding:0px 5px;">
      <strong><?= $_ppp_secrets ?></strong>: User authentication credentials for PPP connections
    </p>
    <p style="padding:0px 5px;">
      <strong><?= $_name ?></strong>: Username for PPP authentication
    </p>
    <p style="padding:0px 5px;">
      <strong><?= $_password ?></strong>: Password for PPP authentication
    </p>
    <p style="padding:0px 5px;">
      <strong>Service</strong>: Connection type (PPPoE, PPTP, L2TP, SSTP, OpenVPN)
    </p>
    <p style="padding:0px 5px;">
      <strong><?= $_profile ?></strong>: PPP profile for this secret (optional)
    </p>
    <p style="padding:0px 5px;">
      <strong>Local Address</strong>: Local IP address for the connection
    </p>
    <p style="padding:0px 5px;">
      <strong>Remote Address</strong>: Remote IP address for the client
    </p>
    <p style="padding:0px 5px;">
      <strong><?= $_comment ?></strong>: Additional notes or description
    </p>
    </td>
  </tr>
</table>
</div>
</div>
</div>
</div>
