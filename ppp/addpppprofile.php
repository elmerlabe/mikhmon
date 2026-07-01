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

  if (isset($_POST['name'])) {
    $name = ($_POST['name']);
    $localaddr = ($_POST['localaddr']);
    $remoteaddr = ($_POST['remoteaddr']);
    $ratelimit = ($_POST['ratelimit']);
    $sessiontimeout = ($_POST['sessiontimeout']);
    $idletimeout = ($_POST['idletimeout']);
    $onlyone = ($_POST['onlyone']);
    $changetcpmss = ($_POST['changetcpmss']);

    $params = array(
      "name" => "$name",
    );

    if ($localaddr != "") {
      $params["local-address"] = "$localaddr";
    }
    if ($remoteaddr != "") {
      $params["remote-address"] = "$remoteaddr";
    }
    if ($ratelimit != "") {
      $params["rate-limit"] = "$ratelimit";
    }
    if ($sessiontimeout != "") {
      $params["session-timeout"] = "$sessiontimeout";
    }
    if ($idletimeout != "") {
      $params["idle-timeout"] = "$idletimeout";
    }
    if ($onlyone != "") {
      $params["only-one"] = "$onlyone";
    }
    if ($changetcpmss != "") {
      $params["change-tcp-mss"] = "$changetcpmss";
    }

    $API->comm("/ppp/profile/add", $params);
    $getprofile = $API->comm("/ppp/profile/print", array(
      "?name" => "$name",
    ));
    $pid = $getprofile[0]['.id'];
    echo "<script>window.location='./?ppp=edit-profile&name=" . $pid . "&session=" . $session . "'</script>";
  }
}
?>
<div class="row">
<div class="col-8">
<div class="card box-bordered">
  <div class="card-header">
  <h3><i class="fa fa-plus"></i> <?= $_add ?> <?= $_ppp_profiles ?> <small id="loader" style="display: none;" ><i><i class='fa fa-circle-o-notch fa-spin'></i> <?= $_processing ?> </i></small></h3>
  </div>
  <div class="card-body">
<form autocomplete="off" method="post" action="">
  <div>
    <a class='btn bg-warning' href='./?ppp=profiles&session=<?= $session; ?>'> <i class='fa fa-close'></i> <?= $_close ?></a>
    <button type="submit" onclick="loader()" class="btn bg-primary" name="save"><i class="fa fa-save"></i> <?= $_save ?></button>
  </div>

<table class="table">
  <tr>
    <td class="align-middle" ><?= $_name ?></td><td><input class="form-control" type="text" autocomplete="off" name="name" value="" required="1" autofocus></td>
  </tr>
  <tr>
    <td class="align-middle">Local Address</td><td><input class="form-control" type="text" autocomplete="off" name="localaddr" value="" placeholder="e.g. 192.168.1.1"></td>
  </tr>
  <tr>
    <td class="align-middle">Remote Address</td><td><input class="form-control" type="text" autocomplete="off" name="remoteaddr" value="" placeholder="e.g. 192.168.2.0/24"></td>
  </tr>
  <tr>
    <td class="align-middle">Rate Limit</td><td><input class="form-control" type="text" autocomplete="off" name="ratelimit" value="" placeholder="e.g. 1M/2M"></td>
  </tr>
  <tr>
    <td class="align-middle">Session Timeout</td><td><input class="form-control" type="text" autocomplete="off" name="sessiontimeout" value="" placeholder="e.g. 1d, 8h"></td>
  </tr>
  <tr>
    <td class="align-middle">Idle Timeout</td><td><input class="form-control" type="text" autocomplete="off" name="idletimeout" value="" placeholder="e.g. 15m"></td>
  </tr>
  <tr>
    <td class="align-middle">Only One</td><td>
		<select class="form-control" name="onlyone">
			<option value=""></option>
			<option value="yes">Yes</option>
			<option value="no">No</option>
		</select>
	</td>
  </tr>
  <tr>
    <td class="align-middle">Change TCP MSS</td><td>
		<select class="form-control" name="changetcpmss">
			<option value=""></option>
			<option value="yes">Yes</option>
			<option value="no">No</option>
			<option value="default">Default</option>
		</select>
	</td>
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
      <strong><?= $_ppp_profiles ?></strong>: Configuration profiles for PPP connections
    </p>
    <p style="padding:0px 5px;">
      <strong>Local Address</strong>: IP address assigned by the server
    </p>
    <p style="padding:0px 5px;">
      <strong>Remote Address</strong>: IP pool for connected clients
    </p>
    <p style="padding:0px 5px;">
      <strong>Rate Limit</strong>: Bandwidth limitation (upload/download)
    </p>
    <p style="padding:0px 5px;">
      <strong>Session Timeout</strong>: Maximum connection duration
    </p>
    <p style="padding:0px 5px;">
      <strong>Idle Timeout</strong>: Disconnection after inactivity
    </p>
    <p style="padding:0px 5px;">
      <strong>Only One</strong>: Allow only one session per user
    </p>
    <p style="padding:0px 5px;">
      <strong>Change TCP MSS</strong>: Adjust TCP Maximum Segment Size
    </p>
    </td>
  </tr>
</table>
</div>
</div>
</div>
</div>
