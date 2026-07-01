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

  if (substr($_GET['name'], 0, 1) == "*") {
    $profilebyname = $_GET['name'];
  } elseif (substr($_GET['name'], 0, 1) != "") {
    $getprofile = $API->comm("/ppp/profile/print", array(
      "?name" => $_GET['name'],
    ));
    $profilebyname = $getprofile[0]['.id'];
  }

  $getprofile = $API->comm("/ppp/profile/print", array(
    "?.id" => "$profilebyname",
  ));
  $profiledetails = $getprofile[0];
  $pid = $profiledetails['.id'];
  $pname = $profiledetails['name'];
  $plocaladdr = $profiledetails['local-address'];
  $premoteaddr = $profiledetails['remote-address'];
  $pratelimit = $profiledetails['rate-limit'];
  $psessiontimeout = $profiledetails['session-timeout'];
  $pidletimeout = $profiledetails['idle-timeout'];
  $ponlyone = $profiledetails['only-one'];
  $pchangetcpmss = $profiledetails['change-tcp-mss'];

  if ($pname == "") {
    echo "<b>Profile not found redirect to profiles list...</b>";
    echo "<script>window.location='./?ppp=profiles&session=" . $session . "'</script>";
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
      ".id" => "$pid",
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

    $API->comm("/ppp/profile/set", $params);
    echo "<script>window.location='./?ppp=edit-profile&name=" . $pid . "&session=" . $session . "'</script>";
  }
}
?>
<div class="row">
<div class="col-12">
<div class="card">
<div class="card-header">
    <h3><i class="fa fa-edit"></i> <?= $_edit ?> <?= $_ppp_profiles ?> - <?php echo $pname; ?></h3>
</div>
<div class="card-body">
<form autocomplete="off" method="post" action="">
  <div>
    <a class='btn bg-warning' href='./?ppp=profiles&session=<?= $session; ?>'><i class='fa fa-close'></i> <?= $_close ?></a>
    <button type="submit" onclick="loader()" class="btn bg-primary" name="save"><i class="fa fa-save"></i> <?= $_save ?></button>
  </div>

<table class="table">
  <tr>
    <td class="align-middle" ><?= $_name ?></td><td><input class="form-control" type="text" autocomplete="off" name="name" value="<?= $pname; ?>" required="1" autofocus></td>
  </tr>
  <tr>
    <td class="align-middle">Local Address</td><td><input class="form-control" type="text" autocomplete="off" name="localaddr" value="<?= $plocaladdr; ?>"></td>
  </tr>
  <tr>
    <td class="align-middle">Remote Address</td><td><input class="form-control" type="text" autocomplete="off" name="remoteaddr" value="<?= $premoteaddr; ?>"></td>
  </tr>
  <tr>
    <td class="align-middle">Rate Limit</td><td><input class="form-control" type="text" autocomplete="off" name="ratelimit" value="<?= $pratelimit; ?>"></td>
  </tr>
  <tr>
    <td class="align-middle">Session Timeout</td><td><input class="form-control" type="text" autocomplete="off" name="sessiontimeout" value="<?= $psessiontimeout; ?>"></td>
  </tr>
  <tr>
    <td class="align-middle">Idle Timeout</td><td><input class="form-control" type="text" autocomplete="off" name="idletimeout" value="<?= $pidletimeout; ?>"></td>
  </tr>
  <tr>
    <td class="align-middle">Only One</td><td>
		<select class="form-control" name="onlyone">
			<option value=""></option>
			<option value="yes" <?php if($ponlyone=="yes") echo "selected"; ?>>Yes</option>
			<option value="no" <?php if($ponlyone=="no") echo "selected"; ?>>No</option>
		</select>
	</td>
  </tr>
  <tr>
    <td class="align-middle">Change TCP MSS</td><td>
		<select class="form-control" name="changetcpmss">
			<option value=""></option>
			<option value="yes" <?php if($pchangetcpmss=="yes") echo "selected"; ?>>Yes</option>
			<option value="no" <?php if($pchangetcpmss=="no") echo "selected"; ?>>No</option>
			<option value="default" <?php if($pchangetcpmss=="default") echo "selected"; ?>>Default</option>
		</select>
	</td>
  </tr>
</table>
</form>
</div>
</div>
</div>
</div>
