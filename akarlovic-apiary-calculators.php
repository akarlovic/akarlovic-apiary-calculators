<?php
/**
 * Plugin Name: Akarlovic – Apiary Calculators
 * Description: Ten multilingual interactive beekeeping calculators available through shortcodes.
 * Version: 2.4.1
 * Author: Antun Karlovic
 * Author Email: antun.karlovic@gmail.com
 * Author URI: https://pcelarstvo.hr
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * Text Domain: akarlovic-apiary-calculators
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 */
if (!defined('ABSPATH')) exit;
register_activation_hook(__FILE__, function () {
 if (is_plugin_active('pcelarstvo-online-kalkulatori/pcelarstvo-online-kalkulatori.php') || (is_multisite() && is_plugin_active_for_network('pcelarstvo-online-kalkulatori/pcelarstvo-online-kalkulatori.php'))) {
  wp_die(esc_html__('Deactivate the previous calculator plugin before activating this version.', 'akarlovic-apiary-calculators'));
 }
});
function akac_definitions() {
 return [
 'isplativost'=>['Isplativost pčelarstva', [['Broj zajednica',100],['Prinos po zajednici (kg)',35],['Godišnji troškovi bez vlastitog rada (€)',10000],['Sati rada na pčelinjaku godišnje',500],['Cijena rada po satu (€)',10],['Prodajna cijena (€/kg)',10],['Potpore i ostali prihodi (€)',0],['Udio prodane proizvodnje (%)',100,100]], ['Proizvodnja (kg)','Prodana količina (kg)','Ukupni troškovi (€)','Prihod od meda (€)','Ukupni prihodi (€)','Proizvodna cijena (€/kg)','Minimalna prodajna cijena uz ostale prihode (€/kg)','Poslovni rezultat (€)','Rezultat po zajednici (€)','Marža (%)'], 'Godišnji model; neprodane zalihe nisu prihod. Porezi nisu zasebno obračunati. Vlastiti rad ne uključujte dvaput.'],
 'cijena_meda'=>['Minimalna prodajna cijena meda', [['Ukupni troškovi s radom (€)',15000],['Planirana prodaja (kg)',3500],['Ostali prihodi (€)',0],['Željena zarada (€)',5000]], ['Cijena pokrića (€/kg)','Ciljana cijena (€/kg)'], 'Koristite očekivanu prodanu količinu, a ne ukupnu proizvodnju.'],
 'sirup'=>['Priprema šećernog sirupa', [['Željena masa sirupa (kg)',10],['Omjer – dijelovi šećera',1],['Omjer – dijelovi vode',1]], ['Šećer (kg)','Voda (kg)','Voda približno (l)','Udio šećera (%)'], 'Omjeri su maseni. Ne prihranjujte sirupom tijekom proizvodnje meda namijenjenog ljudskoj prehrani.'],
 'selidba'=>['Troškovi selidbe pčelinjaka', [['Ukupna udaljenost svih vožnji (km)',200],['Potrošnja (l/100 km)',12],['Cijena goriva (€/l)',1.5],['Trošak cestarine (€)',0],['Ostali troškovi s radom (€)',100],['Broj zajednica',50]], ['Gorivo (l)','Trošak goriva (€)','Ukupni trošak (€)','Trošak po zajednici (€)'], 'Uključite povratne vožnje, rad i amortizaciju. Cestarinu unesite zasebno.'],
 'zimske_zalihe'=>['Procjena zimskih zaliha', [['Broj zajednica',50],['Ciljana zaliha po zajednici (kg)',18],['Procijenjena postojeća zaliha po zajednici (kg)',12]], ['Ciljana ukupna zaliha (kg)','Manjak po zajednici (kg)','Ukupni procijenjeni manjak (kg)'], 'Cilj je korisnički unos, ne univerzalna preporuka. Procijenite svaku zajednicu zasebno; manjak zaliha nije jednak masi potrebnog sirupa.'],
 'varoa'=>['Infestacija varoom', [['Broj pregledanih odraslih pčela',300],['Broj pronađenih grinja',9]], ['Grinje na 100 pčela (%)'], 'Za uzorak odraslih pčela, ne za prirodni pad grinja. Rezultat ne predstavlja infestaciju legla. Pragovi ovise o sezoni i metodi; savjetujte se s veterinarom.'],
 'ulaganje'=>['Ulaganje u osnivanje pčelinjaka', [['Broj zajednica',20],['Cijena jedne košnice u €',120],['Cijena pčela po zajednici (€)',100],['Ulaganje u opremu (€)',2000],['Ostala početna ulaganja (€)',500]], ['Ukupno ulaganje (€)','Ulaganje po zajednici (€)'], 'Ne uključuje buduće operativne troškove osim ako ih sami unesete.'],
 'amortizacija'=>['Amortizacija pčelarske opreme', [['Nabavna vrijednost (€)',5000],['Ostatak vrijednosti (€)',500],['Vijek uporabe (godina)',10],['Broj zajednica',100]], ['Godišnja amortizacija (€)','Mjesečna amortizacija (€)','Godišnje po zajednici (€)'], 'Linearna ekonomska amortizacija; nije porezni obračun.'],
 'vlaga_meda'=>['Vlaga pri miješanju meda', [['Masa prve količine (kg)',20],['Vlaga prve količine (%)',17,100],['Masa druge količine (kg)',10],['Vlaga druge količine (%)',19,100]], ['Ukupna masa (kg)','Procijenjena vlaga (%)'], 'Maseni prosjek, bez gubitka vode. Nije potvrda sukladnosti ni sigurnosti meda; izmjerite homogenizirani proizvod. Ne koristite za prikrivanje neispravnosti.'],
 'proizvodi'=>['Prihodi od pčelinjih proizvoda', [['Prodani med (kg)',1000],['Cijena meda (€/kg)',10],['Prodana pelud (kg)',20],['Cijena peludi (€/kg)',30],['Prodani propolis (kg)',2],['Cijena propolisa (€/kg)',100],['Prodani vosak (kg)',10],['Cijena voska (€/kg)',15],['Ostali prihodi (€)',0],['Ukupni troškovi (€)',5000]], ['Prihod od meda (€)','Prihod od peludi (€)','Prihod od propolisa (€)','Prihod od voska (€)','Ukupni prihodi (€)','Poslovni rezultat (€)'], 'Unesite stvarno prodane količine. Troškovi trebaju obuhvatiti sve proizvode.']
 ];
}
function akac_languages(){return ['hr'=>'Hrvatski','en'=>'English','de'=>'Deutsch','sl'=>'Slovenščina','it'=>'Italiano','sr'=>'Српски (ћирилица)','bs'=>'Bosanski (BiH)','mk'=>'Македонски','hu'=>'Magyar','uk'=>'Українська'];}
function akac_settings(){return wp_parse_args(get_option('pok_settings',[]),['lang'=>'auto','switch'=>1,'credit'=>0,'link'=>0]);}
function akac_lang(){ $l=akac_settings()['lang']; if(isset(akac_languages()[$l])) return $l; $l=strtolower(substr((string)get_locale(),0,2)); return isset(akac_languages()[$l])?$l:'en'; }
function akac_tr($text){$i=array_search(akac_lang(),['en','de','sl','it','sr','bs','mk','hu','uk'],true);$d=akac_dict();return $i!==false?($d[$text][$i]??$text):$text;}
function akac_dict(){static $d=null;if($d===null)$d=json_decode(file_get_contents(__DIR__.'/translations.json'),true);return $d;}
function akac_render($key) {
 $defs=akac_definitions(); if (!isset($defs[$key])) return '';
 $d=$defs[$key]; $id=wp_unique_id('pok-');
 wp_enqueue_style('akac-style',plugins_url('style.css',__FILE__),[], '2.4.1');
 wp_enqueue_script('akac-script',plugins_url('calc.js',__FILE__),[], '2.4.1',true);
 wp_localize_script('akac-script','pokTranslations',akac_dict());
 ob_start(); ?>
 <section class="pok" data-pok="<?php echo esc_attr($key); ?>" data-lang="<?php echo esc_attr(akac_lang()); ?>">
 <header class="pok-head"><h2><?php echo esc_html($d[0]); ?></h2><p>Prilagodite podatke vlastitom pčelinjaku</p></header>
 <div class="pok-body"><?php if(akac_settings()['switch']): ?><label class="pok-language"><span>Jezik</span><select class="pok-lang"><?php foreach(akac_languages() as $code=>$name): ?><option value="<?php echo esc_attr($code); ?>" <?php selected(akac_lang(),$code); ?>><?php echo esc_html($name); ?></option><?php endforeach; ?></select></label><?php endif; ?><div class="pok-grid">
 <?php foreach($d[1] as $i=>$f): $fid=$id.'-'.$i; ?>
 <div><label for="<?php echo esc_attr($fid); ?>"><?php echo esc_html($f[0]); ?></label><input id="<?php echo esc_attr($fid); ?>" type="number" min="0" step="any" <?php if(isset($f[2])): ?>max="<?php echo esc_attr($f[2]); ?>"<?php endif; ?> value="<?php echo esc_attr($f[1]); ?>" data-default="<?php echo esc_attr($f[1]); ?>"></div>
 <?php if($key==='isplativost' && $i===4): ?><div class="pok-result"><span>Vrijednost vlastitog rada (€)</span><output data-labor>—</output></div><?php endif; ?><?php endforeach; ?></div><div class="pok-error" role="status"></div><div class="pok-grid pok-results" aria-live="polite">
 <?php foreach($d[2] as $label): ?><div class="pok-result"><span><?php echo esc_html($label); ?></span><output>—</output></div><?php endforeach; ?></div>
 <button type="button" class="pok-reset">Vrati početne vrijednosti</button><p class="pok-note"><?php echo esc_html($d[3]); ?> Početne vrijednosti su ilustrativne.</p><noscript>Za izračun je potreban JavaScript.</noscript></div>
 <?php $o=akac_settings(); if($o['credit'] || $o['link']): ?><footer class="pok-foot"><?php if($o['credit']): ?>© Antun Karlovic<?php endif; ?><?php if($o['credit'] && $o['link']): ?> · <?php endif; ?><?php if($o['link']): ?><a href="https://pcelarstvo.hr">Pcelarstvo.hr</a><?php endif; ?></footer><?php endif; ?></section>
 <?php return ob_get_clean();
}
add_action('init',function(){ foreach(akac_definitions() as $key=>$d) add_shortcode('pcelarstvo_'.$key,function() use($key){return akac_render($key);}); add_shortcode('pcelarstvo_kalkulatori',function(){return implode('',array_map('akac_render',array_keys(akac_definitions())));}); });
add_action('admin_init',function(){register_setting('pok_group','pok_settings',['sanitize_callback'=>function($v){$v=is_array($v)?$v:[];return ['lang'=>isset($v['lang'])&&is_string($v['lang'])&&($v['lang']==='auto'||isset(akac_languages()[$v['lang']]))?$v['lang']:'auto','switch'=>empty($v['switch'])?0:1,'credit'=>empty($v['credit'])?0:1,'link'=>empty($v['link'])?0:1];}]);});
add_action('admin_menu',function(){add_menu_page('Beekeeping Tools','Beekeeping Tools','manage_options','akac-shortcodes','akac_admin','dashicons-calculator',58);});
add_action('admin_enqueue_scripts',function($hook){if($hook==='toplevel_page_akac-shortcodes'){wp_enqueue_script('akac-admin-copy',plugins_url('admin-copy.js',__FILE__),[],'2.4.1',true);wp_localize_script('akac-admin-copy','pokAdminCopy',['ok'=>akac_tr('Kopirano!'),'fail'=>akac_tr('Kopiranje nije uspjelo. Označite i kopirajte kod ručno.')]);}});
function akac_copy_button(){return '<button type="button" class="button pok-copy" aria-label="'.esc_attr(akac_tr('Kopiraj shortcode')).'" title="'.esc_attr(akac_tr('Kopiraj shortcode')).'"><span class="dashicons dashicons-admin-page" aria-hidden="true" style="vertical-align:middle"></span></button> <span class="pok-copy-status" role="status"></span>';}
function akac_admin(){if(!current_user_can('manage_options'))return;$o=akac_settings(); ?>
<div class="wrap" lang="<?php echo esc_attr(akac_lang()); ?>"><h1>Akarlovic – Apiary Calculators</h1><p>Antun Karlovic · <a href="mailto:antun.karlovic@gmail.com">antun.karlovic@gmail.com</a> · <a href="https://pcelarstvo.hr">pcelarstvo.hr</a> · <a href="https://github.com/akarlovic">GitHub</a> · v2.4.1</p>
<form method="post" action="options.php"><?php settings_fields('pok_group'); ?><table class="form-table"><tr><th><label for="pok-admin-lang"><?php echo esc_html(akac_tr('Početni jezik kalkulatora')); ?></label></th><td><select id="pok-admin-lang" name="pok_settings[lang]"><?php foreach(['auto'=>akac_tr('Automatski – prema jeziku stranice')]+akac_languages() as $k=>$v): ?><option value="<?php echo esc_attr($k); ?>" <?php selected($o['lang'],$k); ?>><?php echo esc_html($v); ?></option><?php endforeach; ?></select></td></tr>
<?php foreach(['switch'=>'Posjetitelj može promijeniti jezik','credit'=>'Prikaži potpis autora','link'=>'Prikaži poveznicu na stranicu autora'] as $k=>$label): ?><tr><th><label for="pok-setting-<?php echo esc_attr($k); ?>"><?php echo esc_html(akac_tr($label)); ?></label></th><td><input id="pok-setting-<?php echo esc_attr($k); ?>" type="checkbox" name="pok_settings[<?php echo esc_attr($k); ?>]" value="1" <?php checked($o[$k],1); ?>></td></tr><?php endforeach; ?></table><?php submit_button(akac_tr('Spremi postavke')); ?></form>
<div class="notice notice-info inline" style="padding:12px 16px"><h2><?php echo esc_html(akac_tr('NAPOMENA')); ?></h2>
<p><?php echo esc_html(akac_tr('Nadogradnje ovog dodatka provode se putem službenog WordPress sustava nadogradnji.')); ?></p>
<p><?php echo esc_html(akac_tr('Automatske nadogradnje možete uključiti ili isključiti u WordPress izborniku Dodaci.')); ?></p>
<p><?php echo esc_html(akac_tr('Za ručne nadogradnje posjetite službeni WordPress repozitorij:')); ?> <a href="https://wordpress.org/plugins/">https://wordpress.org/plugins/</a></p>
<p><?php echo esc_html(akac_tr('Nadogradnje su dostupne tek nakon objave dodatka u repozitoriju. WordPress i hosting mogu ograničiti automatske nadogradnje.')); ?></p>
</div><h2><?php echo esc_html(akac_tr('Shortcode oznake')); ?></h2><table id="pok-shortcode-list" class="widefat striped"><tbody><?php foreach(akac_definitions() as $key=>$d): ?><tr><td><?php echo esc_html(akac_tr($d[0])); ?></td><td><code>[pcelarstvo_<?php echo esc_html($key); ?>]</code> <?php echo wp_kses(akac_copy_button(), ['button'=>['type'=>true,'class'=>true,'aria-label'=>true,'title'=>true], 'span'=>['class'=>true,'aria-hidden'=>true,'style'=>true,'role'=>true]]); ?></td></tr><?php endforeach; ?><tr><td><?php echo esc_html(akac_tr('Svi kalkulatori')); ?></td><td><code>[pcelarstvo_kalkulatori]</code> <?php echo wp_kses(akac_copy_button(), ['button'=>['type'=>true,'class'=>true,'aria-label'=>true,'title'=>true], 'span'=>['class'=>true,'aria-hidden'=>true,'style'=>true,'role'=>true]]); ?></td></tr></tbody></table></div><?php }
add_action('wp_enqueue_scripts',function(){wp_enqueue_style('akac-style',plugins_url('style.css',__FILE__),[],'2.4.1');});
