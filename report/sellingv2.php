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

	// Report v2 always loads the full mikhmon dataset; the From/To range,
	// search, profile and per-page filters are all applied client-side.
	$rows = array();
	$profiles = array();

	if ($API->connect($iphost, $userhost, decrypt($passwdhost))) {
		$getData = $API->comm("/system/script/print", array(
			"?comment" => "mikhmon",
		));
		$TotalReg = count($getData);

		for ($i = 0; $i < $TotalReg; $i++) {
			$getname = explode("-|-", $getData[$i]['name']);
			// Skip malformed / non-sale scripts.
			if (count($getname) < 9) {
				continue;
			}
			$profile = $getname[7];
			$rows[] = array(
				"date"    => $getname[0],
				"time"    => $getname[1],
				"code"    => $getname[2],
				"amount"  => $getname[3],
				"profile" => $profile,
				"comment" => $getname[8],
			);
			if ($profile != "" && !in_array($profile, $profiles)) {
				$profiles[] = $profile;
			}
		}
		sort($profiles);
	}
}
?>
<script>
	// Data + config handed off from PHP to the client-side filter engine.
	const salesData = <?= json_encode($rows ? $rows : array()) ?>;
	const salesProfiles = <?= json_encode($profiles ? $profiles : array()) ?>;
	const salesCurrency = "<?= $currency ?>";
</script>

<style>
/* ---- Report v2 UI (scoped to #reportV2) ---- */
#reportV2 .v2-cards { display:flex; flex-wrap:wrap; margin:0 -6px 6px; }
#reportV2 .v2-cards > div { padding:6px; box-sizing:border-box; }
#reportV2 .v2-card {
	background:#fff; border:1px solid #e3e3e3; border-radius:5px;
	padding:12px 14px; height:100%;
	box-shadow:0 1px 3px rgba(0,0,0,.08);
	border-bottom:3px solid var(--v2-accent, #20a8d8);
}
#reportV2 .v2-card .v2-label { font-size:13px; font-weight:600; color:#6b7280; }
#reportV2 .v2-card .v2-desc  { font-size:11px; color:#9aa1ab; margin-top:2px; }
#reportV2 .v2-card .v2-val   { font-size:24px; font-weight:700; margin-top:6px; color:var(--v2-accent, #20a8d8); }

#reportV2 .v2-toolbar {
	background:#fff; border:1px solid #e3e3e3; border-radius:5px;
	box-shadow:0 1px 3px rgba(0,0,0,.08); padding:12px 14px; margin-bottom:12px;
	display:flex; flex-wrap:wrap; align-items:flex-end; gap:10px;
}
#reportV2 .v2-field { display:flex; flex-direction:column; }
#reportV2 .v2-field label { font-size:11px; font-weight:600; color:#6b7280; margin-bottom:3px; text-transform:uppercase; letter-spacing:.3px; }
#reportV2 .v2-field .form-control { min-width:120px; }
#reportV2 .v2-field.grow { flex:1 1 200px; }
#reportV2 .v2-field.grow .form-control { width:100%; min-width:0; }
#reportV2 .v2-toolbar .v2-actions { margin-left:auto; }

/* Sticky table header + zebra rows */
#reportV2 .v2-table-wrap { border:1px solid #e3e3e3; border-radius:5px; overflow:auto; max-height:65vh; }
#reportV2 #dataTable { margin:0; }
#reportV2 #dataTable thead th {
	position:sticky; top:0; z-index:3;
	background:#F5F6F7; box-shadow:inset 0 -1px 0 #c1c1c1;
}
#reportV2 #dataTable tbody tr:nth-child(even) { background:#fafafa; }
#reportV2 #dataTable th.num, #reportV2 #dataTable td.num { text-align:right; }
#reportV2 #dataTable th.no, #reportV2 #dataTable td.no { width:48px; text-align:center; }

#reportV2 .v2-pager { display:flex; align-items:center; justify-content:flex-end; gap:6px; margin-top:10px; }
#reportV2 .v2-pager .v2-pageinfo { color:#6b7280; margin-right:6px; }
</style>

<div class="row" id="reportV2">
<div class="col-12">
<div class="card">
<div class="card-header">
	<h3><i class="fa fa-money"></i> <?= $_selling_report ?> v2 <small id="v2Loader" style="display:none;"><i><i class="fa fa-circle-o-notch fa-spin"></i> <?= $_processing ?></i></small></h3>
</div>
<div class="card-body">

	<!-- Summary cards -->
	<div class="v2-cards">
		<div style="width:33.33%;">
			<div class="v2-card" style="--v2-accent:#20a8d8;">
				<div class="v2-label"><?= $_total ?></div>
				<div class="v2-desc">All sales in range</div>
				<div class="v2-val" id="totalAmount"><?= $currency ?> 0</div>
			</div>
		</div>
		<div style="width:33.33%;">
			<div class="v2-card" style="--v2-accent:#4dbd74;">
				<div class="v2-label"><span id="sellerName">Seller</span> share</div>
				<div class="v2-desc">Seller's computed share</div>
				<div class="v2-val" id="sellerShare"><?= $currency ?> 0</div>
			</div>
		</div>
		<div style="width:33.33%;">
			<div class="v2-card" style="--v2-accent:#6f42c1;">
				<div class="v2-label">Mugiwara share</div>
				<div class="v2-desc">Remaining share</div>
				<div class="v2-val" id="mgwShare"><?= $currency ?> 0</div>
			</div>
		</div>
	</div>

	<!-- Per-profile cards -->
	<div class="v2-cards" id="profileCards"></div>

	<!-- Filter toolbar -->
	<div class="v2-toolbar">
		<div class="v2-field">
			<label><?= $_date ?> From</label>
			<input type="date" id="dateFrom" class="form-control">
		</div>
		<div class="v2-field">
			<label><?= $_date ?> To</label>
			<input type="date" id="dateTo" class="form-control">
		</div>
		<div class="v2-field grow">
			<label><?= $_search ?></label>
			<input type="text" id="search" class="form-control" placeholder="<?= $_user_name ?> / <?= $_comment ?>">
		</div>
		<div class="v2-field">
			<label><?= $_profile ?></label>
			<select id="profile" class="form-control"></select>
		</div>
		<div class="v2-field">
			<label>Seller</label>
			<select id="seller" class="form-control">
				<option value="">All sellers</option>
				<option value="Sam">Sam</option>
				<option value="May2x">May2x</option>
				<option value="Elay">Elay</option>
				<option value="Kulot">Kulot</option>
				<option value="Xerxes">Xerxes</option>
				<option value="Angelyn">Angelyn</option>
				<option value="Jomar">Jomar</option>
				<option value="Bobot">Bobot</option>
			</select>
		</div>
		<div class="v2-field">
			<label>Share %</label>
			<select id="sharePercent" class="form-control">
				<option value="0.20">20</option>
				<option value="0.25">25</option>
				<option value="0.30" selected>30</option>
				<option value="0.35">35</option>
				<option value="0.40">40</option>
				<option value="0.45">45</option>
				<option value="0.50">50</option>
			</select>
		</div>
		<div class="v2-field">
			<label>Show</label>
			<select id="perPage" class="form-control">
				<option value="10">10</option>
				<option value="20" selected>20</option>
				<option value="50">50</option>
				<option value="100">100</option>
			</select>
		</div>
		<div class="v2-field v2-actions">
			<label>&nbsp;</label>
			<button class="btn bg-primary" id="csvBtn" onclick="downloadFilteredCSV()" title="Download selling report"><i class="fa fa-download"></i> CSV</button>
		</div>
	</div>

	<!-- Table -->
	<div class="v2-table-wrap">
		<table id="dataTable" class="table table-bordered table-hover text-nowrap">
			<thead class="thead-light">
			<tr>
				<th class="no">&#8470;</th>
				<th><?= $_date ?></th>
				<th><?= $_time ?></th>
				<th><?= $_user_name ?></th>
				<th><?= $_profile ?></th>
				<th><?= $_comment ?></th>
				<th class="num"><?= $_price ?></th>
			</tr>
			</thead>
			<tbody id="tableData"></tbody>
		</table>
	</div>

	<!-- Pager -->
	<div class="v2-pager">
		<span class="v2-pageinfo">Page <span id="pageData">1</span> of <span id="totalPageData">-</span></span>
		<button type="button" class="btn bg-primary" onclick="prevPage()"><i class="fa fa-angle-left"></i> Prev</button>
		<button type="button" class="btn bg-primary" onclick="nextPage()">Next <i class="fa fa-angle-right"></i></button>
	</div>

</div>
</div>
</div>
</div>

<script>
// ---- Report v2 client-side filter engine ----
// Adapted from mikrotik-api-node/public/asset/js/sales.js, minus the
// seller/share features (mikhmon has no seller data). jQuery is loaded globally.

let page = 1;
let perPage = 20;
let totalPage = 0;
let totalAmount = 0;
let profileTotals = {};

const monthMap = { jan:0, feb:1, mar:2, apr:3, may:4, jun:5, jul:6, aug:7, sep:8, oct:9, nov:10, dec:11 };

const slugify = (s) => String(s).toLowerCase().replace(/[^a-z0-9]/g, '-');

// mikhmon stores date as "mon/dd/yyyy" (e.g. aug/25/2026); fall back to Date().
const parseSaleDate = (str) => {
  if (!str) return null;
  const parts = String(str).toLowerCase().split('/');
  if (parts.length === 3 && monthMap[parts[0]] !== undefined) {
    return new Date(parseInt(parts[2], 10), monthMap[parts[0]], parseInt(parts[1], 10));
  }
  const d = new Date(str);
  return isNaN(d.getTime()) ? null : d;
};

const inputToDate = (val, endOfDay) => {
  if (!val) return null;
  const p = val.split('-');
  if (p.length !== 3) return null;
  return endOfDay
    ? new Date(+p[0], +p[1] - 1, +p[2], 23, 59, 59)
    : new Date(+p[0], +p[1] - 1, +p[2], 0, 0, 0);
};

const fmtMoney = (n) => salesCurrency + ' ' + Number(n).toLocaleString();

const filterData = () => {
  const prof = $('#profile').val();
  const search = $('#search').val().toLowerCase();
  const seller = $('#seller').val().toLowerCase();
  const sellerPrefix = seller.substring(0, 1);
  const from = inputToDate($('#dateFrom').val(), false);
  const to = inputToDate($('#dateTo').val(), true);

  let ttlAmount = 0;
  profileTotals = {};

  const filtered = salesData.filter((item) => {
    const profile = (item.profile || '').toLowerCase();
    const comment = (item.comment || '').toLowerCase();
    const code = (item.code || '').toLowerCase();
    const cPrefix = code.substring(0, 1);
    const d = parseSaleDate(item.date);

    const matchProfile = prof === '' || prof === item.profile;
    const matchSearch = search === '' ||
      profile.includes(search) || comment.includes(search) || code.includes(search);
    // Seller: match voucher-code prefix OR seller name inside the comment (as in sales.js).
    const matchSeller = sellerPrefix === '' ||
      sellerPrefix === cPrefix || comment.includes(seller);
    const matchFrom = !from || (d && d.getTime() >= from.getTime());
    const matchTo = !to || (d && d.getTime() <= to.getTime());

    return matchProfile && matchSearch && matchSeller && matchFrom && matchTo;
  });

  filtered.forEach((item) => {
    const amt = Number(item.amount) || 0;
    ttlAmount += amt;
    profileTotals[item.profile] = (profileTotals[item.profile] || 0) + amt;
  });

  totalAmount = ttlAmount;
  return filtered;
};

const dispalySalesData = (paginated) => {
  const tableData = document.getElementById('tableData');
  let html = '';
  paginated.forEach((d, index) => {
    html += '<tr><th class="no" scope="row">' + ((page - 1) * perPage + index + 1) + '</th>' +
      '<td>' + d.date + '</td>' +
      '<td>' + d.time + '</td>' +
      '<td>' + d.code + '</td>' +
      '<td>' + d.profile + '</td>' +
      '<td>' + d.comment + '</td>' +
      '<td class="num">' + d.amount + '</td></tr>';
  });
  tableData.innerHTML = html;
};

const displaySummary = () => {
  document.getElementById('totalAmount').innerHTML = fmtMoney(totalAmount);
  salesProfiles.forEach((p) => {
    const el = document.getElementById('profileSales-' + slugify(p));
    if (el) el.innerHTML = fmtMoney(profileTotals[p] || 0);
  });
};

// Seller share = ceil(percent * total); Mugiwara share = the remainder (as in sales.js).
const calculateShares = () => {
  const seller = $('#seller').val();
  const percent = Number($('#sharePercent').val());
  let sellerShare = 0;
  let mgwShare = 0;
  let name = 'Seller';

  if (seller !== '') {
    sellerShare = Math.ceil(percent * totalAmount);
    mgwShare = totalAmount - sellerShare;
    name = seller;
  }

  document.getElementById('sellerName').innerHTML = name;
  document.getElementById('sellerShare').innerHTML = fmtMoney(sellerShare);
  document.getElementById('mgwShare').innerHTML = fmtMoney(mgwShare);
};

const paginateData = (data) => {
  totalPage = Math.max(1, Math.ceil(data.length / perPage));
  if (page > totalPage) page = totalPage;
  const startIndex = (page - 1) * perPage;
  dispalySalesData(data.slice(startIndex, startIndex + perPage));
  document.getElementById('pageData').innerHTML = page;
  document.getElementById('totalPageData').innerHTML = totalPage;
  displaySummary();
  calculateShares();
};

const applyFilters = () => {
  page = 1;
  paginateData(filterData());
};

const handleSearch = () => applyFilters();

const handleShowPerPage = () => {
  perPage = Number($('#perPage').val());
  applyFilters();
};

const prevPage = () => {
  if (page > 1) { page -= 1; paginateData(filterData()); }
};

const nextPage = () => {
  if (page < totalPage) { page += 1; paginateData(filterData()); }
};

const downloadFilteredCSV = () => {
  const rows = filterData();
  const header = ['#', 'Date', 'Time', 'Code', 'Profile', 'Comment', 'Amount'];
  const lines = [header.join(',')];
  rows.forEach((d, i) => {
    const cols = [i + 1, d.date, d.time, d.code, d.profile,
      String(d.comment).replace(/,/g, ' '), d.amount];
    lines.push(cols.join(','));
  });
  const blob = new Blob([lines.join('\n')], { type: 'text/csv' });
  const url = window.URL.createObjectURL(blob);
  const a = document.createElement('a');
  a.setAttribute('href', url);
  a.setAttribute('download', 'report-mikhmon-v2.csv');
  a.style.display = 'none';
  document.body.appendChild(a);
  a.click();
  document.body.removeChild(a);
};

const initProfileControls = () => {
  // Profile dropdown
  let opts = '<option value="">All ' + '<?= $_profile ?>'.toLowerCase() + '</option>';
  salesProfiles.forEach((p) => { opts += '<option value="' + p + '">' + p + '</option>'; });
  $('#profile').html(opts);

  // Per-profile summary cards (white cards, cycling accent color)
  const palette = ['#20a8d8', '#4dbd74', '#f86c6b', '#ffc107', '#6f42c1', '#20c997', '#e83e8c'];
  let cards = '';
  const widthPct = salesProfiles.length > 0
    ? (100 / Math.min(salesProfiles.length, 4)).toFixed(4) : 100;
  salesProfiles.forEach((p, i) => {
    const accent = palette[i % palette.length];
    cards += '<div style="width:' + widthPct + '%;">' +
      '<div class="v2-card" style="--v2-accent:' + accent + ';">' +
      '<div class="v2-label">' + p + '</div>' +
      '<div class="v2-desc">Profile sales</div>' +
      '<div class="v2-val" id="profileSales-' + slugify(p) + '">' + fmtMoney(0) + '</div>' +
      '</div></div>';
  });
  document.getElementById('profileCards').innerHTML = cards;
};

const initDatesValue = () => {
  const now = new Date();
  const addZero = (n) => (n < 10 ? '0' + n : '' + n);
  const y = now.getFullYear();
  const m = addZero(now.getMonth() + 1);
  $('#dateFrom').val(y + '-' + m + '-01');
  $('#dateTo').val(y + '-' + m + '-' + addZero(now.getDate()));
};

$(document).ready(function () {
  initProfileControls();
  initDatesValue();

  $('#search').on('keyup', handleSearch);
  $('#profile').on('change', applyFilters);
  $('#seller').on('change', applyFilters);
  $('#sharePercent').on('change', calculateShares);
  $('#dateFrom, #dateTo').on('change', applyFilters);
  $('#perPage').on('change', handleShowPerPage);

  applyFilters();
});
</script>
