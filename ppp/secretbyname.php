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

  if (substr($secretbyname, 0, 1) == "*") {
    $secretbyname = $secretbyname;
  } elseif (substr($secretbyname, 0, 1) != "") {
    $getsecret = $API->comm("/ppp/secret/print", array(
      "?name" => "$secretbyname",
    ));
    $secretbyname = $getsecret[0]['.id'];
  }

  $getsecret = $API->comm("/ppp/secret/print", array(
    "?.id" => "$secretbyname",
  ));
  $secretdetails = $getsecret[0];
  $sid = $secretdetails['.id'];
  $sname = $secretdetails['name'];
  $spass = $secretdetails['password'];
  $sservice = $secretdetails['service'];
  $sprofile = $secretdetails['profile'];
  $slocaladdr = $secretdetails['local-address'];
  $sremoteaddr = $secretdetails['remote-address'];
  $scomment = $secretdetails['comment'];
  $sdisabled = $secretdetails['disabled'];

  if ($sname == "") {
    echo "<b>Secret not found redirect to secrets list...</b>";
    echo "<script>window.location='./?ppp=secrets&session=" . $session . "'</script>";
  }

  if (isset($_POST['name'])) {
    $name = ($_POST['name']);
    $password = ($_POST['pass']);
    $service = ($_POST['service']);
    $profile = ($_POST['profile']);
    $localaddr = ($_POST['localaddr']);
    $remoteaddr = ($_POST['remoteaddr']);
    $comment = ($_POST['comment']);
    $disabled = ($_POST['disabled']);

    $API->comm("/ppp/secret/set", array(
      ".id" => "$sid",
      "name" => "$name",
      "password" => "$password",
      "service" => "$service",
      "profile" => "$profile",
      "local-address" => "$localaddr",
      "remote-address" => "$remoteaddr",
      "comment" => "$comment",
      "disabled" => "$disabled",
    ));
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
<div class="col-12">
<div class="card">
<div class="card-header">
    <h3><i class="fa fa-edit"></i> <?= $_edit ?> <?= $_ppp_secrets ?> - <?php echo $sname; ?></h3>
</div>
<div class="card-body">
<form autocomplete="off" method="post" action="">
  <div>
    <a class='btn bg-warning' href='./?ppp=secrets&session=<?= $session; ?>'><i class='fa fa-close'></i> <?= $_close ?></a>
    <button type="submit" onclick="loader()" class="btn bg-primary" name="save"><i class="fa fa-save"></i> <?= $_save ?></button>
  </div>

<table class="table">
  <tr>
    <td class="align-middle" ><?= $_name ?></td><td><input class="form-control" type="text" autocomplete="off" name="name" value="<?= $sname; ?>" required="1" autofocus></td>
  </tr>
  <tr>
    <td class="align-middle"><?= $_password ?></td><td>
        <div class="input-group">
          <div class="input-group-11 col-box-10">
            <input class="group-item group-item-l" id="passSecret" type="password" name="pass" autocomplete="new-password" value="<?= $spass; ?>" required="1">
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
			<option value="any" <?php if($sservice=="any") echo "selected"; ?>>any</option>
			<option value="pppoe" <?php if($sservice=="pppoe") echo "selected"; ?>>pppoe</option>
			<option value="pptp" <?php if($sservice=="pptp") echo "selected"; ?>>pptp</option>
			<option value="l2tp" <?php if($sservice=="l2tp") echo "selected"; ?>>l2tp</option>
			<option value="sstp" <?php if($sservice=="sstp") echo "selected"; ?>>sstp</option>
			<option value="ovpn" <?php if($sservice=="ovpn") echo "selected"; ?>>ovpn</option>
		</select>
	</td>
  </tr>
  <tr>
    <td class="align-middle"><?= $_profile ?></td><td>
		<select class="form-control" name="profile">
			<option value=""></option>
			<?php $TotalReg = count($getprofile);
    for ($i = 0; $i < $TotalReg; $i++) {
      $pname = $getprofile[$i]['name'];
      $selected = ($pname == $sprofile) ? "selected" : "";
      echo "<option $selected>" . $pname . "</option>";
    }
    ?>
		</select>
	</td>
  </tr>
  <tr>
    <td class="align-middle">Local Address</td><td><input class="form-control" type="text" autocomplete="off" name="localaddr" value="<?= $slocaladdr; ?>"></td>
  </tr>
  <tr>
    <td class="align-middle">Remote Address</td><td><input class="form-control" type="text" autocomplete="off" name="remoteaddr" value="<?= $sremoteaddr; ?>"></td>
  </tr>
  <tr>
    <td class="align-middle"><?= $_comment ?></td><td><input class="form-control" type="text" autocomplete="off" name="comment" value="<?= $scomment; ?>"></td>
  </tr>
  <tr>
    <td class="align-middle">Disabled</td><td>
		<select class="form-control" name="disabled">
			<option value="no" <?php if($sdisabled!="true") echo "selected"; ?>>No</option>
			<option value="yes" <?php if($sdisabled=="true") echo "selected"; ?>>Yes</option>
		</select>
	</td>
  </tr>
</table>
</form>
</div>
</div>
</div>
</div>
