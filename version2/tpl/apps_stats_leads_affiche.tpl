<?xml version="1.0" encoding="utf-8"?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="fr" xml:lang="fr" dir="ltr">
	<head>
		<base href="{{http_autofull}}" target="_self" />
		<title>Statistiques sur les leads reçus en {{currently_month}}</title>
		<meta name="robots" content="none" />
		<meta name="Language" content="fr" />
		<meta name="Author" content="GEDITECH" />
		<meta name="Expires" content="never" />
		<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
		<meta http-equiv="ImageToolbar" content="No" />
		<meta http-equiv="X-UA-Compatible" content="IE=EmulateIE7" />
		<meta http-equiv="Content-Script-Type" content="text/javascript" />
		<meta http-equiv="Content-Style-Type" content="text/css" />
		<meta http-equiv="Content-Language" content="fr" />
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		<meta http-equiv="Pragma" content="no-cache" />
		<script src="http://code.jquery.com/jquery-latest.js" type="text/javascript" charset="utf-8"></script>
		<script src="javascript.js" type="text/javascript" charset="utf-8"></script>
		<link rel="stylesheet" type="text/css" href="apps_leads_affiche.css" title="Styles CSS" media="all" charset="utf-8" />
	</head>
	<body>
		<div id="main">
			<table cellpadding="1" cellspacing="0" border="0" summary="table">
				<caption>Statistiques sur les leads reçus en {{currently_month}}</caption>
				<thead>
					<tr>
						<th class="side-left">{{href_prev_month}}</th>
						{{ths}}<th rowspan="2">{{day}}<br />{{num}}</th>{{/ths}}
						<th class="side-right" colspan="11">{{href_next_month}}</th>
					</tr>
					<tr>
						<th>provenance</th>
						<th class="side-right total_inter">hypo</th>
						<th class="side-right ficp">ficp</th>
						<th class="side-right total_inter">conso</th>
						<th class="side-right ficp">ficp</th>
						<th class="side-right total_inter">renego</th>
						<th class="side-right ficp">ficp</th>
						<th class="side-right ficp">crd abs</th>
						<th class="side-right total_inter">total</th>
						<th class="side-right total_inter">total ficp</th>
						<th class="side-right total">gains</th>
						<th class="side-right total_inter">gain moyen</th>
					</tr>
				</thead>
				<tfoot>
					<tr>
						<td class="side-left">{{href_index}}</td>
						{{tfs}}<td{{colspan}}>{{total_day}}</td>{{/tfs}}
						<td class="side-right"><strong>{{total_hypo}}</strong></td>
						<td class="side-right"><strong>{{total_hypo_ficp}}</strong></td>
						<td class="side-right"><strong>{{total_conso}}</strong></td>
						<td class="side-right"><strong>{{total_conso_ficp}}</strong></td>
						<td class="side-right"><strong>{{total_renego}}</strong></td>
						<td class="side-right"><strong>{{total_renego_ficp}}</strong></td>
						<td class="side-right"><strong>{{total_crd_abs}}</strong></td>
						<td class="side-right"><strong>{{total_month}}</strong></td>
						<td class="side-right"><strong>{{total_ficp}}</strong></td>
						<td class="side-right"><strong>{{total_gains}} &euro;</strong></td>
						<td class="side-right"><strong>{{total_gains_moyen}} &euro;</strong></td>
					</tr>
				</tfoot>
				<tbody>
				{{tbody}}
					<tr align="center" title="{{w_hostname}}">
						<td class="side-left">{{w_hostname_substr}}</td>
						{{tbs}}<td{{colspan}} class="side-right">{{w_total_day}}</td>{{/tbs}}
						<td class="side-right">{{w_t_h}}</td>
						<td class="side-right" style="color:orange;">{{w_t_f_h}}</td>
						<td class="side-right">{{w_t_c}}</td>
						<td class="side-right" style="color:orange;">{{w_t_f_c}}</td>
						<td class="side-right">{{w_t_r}}</td>
						<td class="side-right" style="color:orange;">{{w_t_f_r}}</td>
						<td class="side-right" style="color:magenta;">{{w_t_v}}</td>
						<td class="side-right"><strong>{{w_total_month}}</strong></td>
						<td class="side-right" style="color:red;">{{w_t_f}}</td>
						<td class="side-right">{{w_t_g}}</td>
						<td class="side-right">{{w_t_ga}}</td>
					</tr>
				{{/tbody}}
				</tbody>
			</table>
			<a href="stats_distributions.php" target="_blank">Voir aussi les stats sur les leads distribués.</a>
			<a href="stats_ventes.php" target="_blank">Stats sur les ventes de chaque lead</a>
			<a href="leads_invendus.php" target="_blank">Voir aussi les leads invendus</a>
			<p>
				<strong>Bon à savoir !!!</strong>
				<br />
				La page s'actualise toutes les heures.
			</p>
		</div>
	</body>
</html>