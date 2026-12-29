<?php
error_reporting(E_ALL);
ini_set('display_errors', TRUE);
ini_set('display_startup_errors', TRUE);
$job_id           = $_POST["job_id"];
$uuid             = $_POST["uuid"];
$ann_source       = $_POST["ann_source"];
$run_mode         = $_POST["run_mode"];
$crit             = $_POST["crit"];
$e_value          = $_POST["e_value"];
$p_value          = $_POST["p_value"];
$q_value          = $_POST["q_value"];
$hype_file_name   = "./$job_id/$job_id.$uuid.$run_mode.$ann_source.tsv" ;
$ipr_tsv_file     = "./$job_id/$job_id.ipr.tsv" ;
$hype_status_file = "./$job_id/$job_id.$uuid.status.txt" ;
$hype_log_file    = "./$job_id/$job_id.$uuid.log" ;
$hype_err_file    = "./$job_id/$job_id.$uuid.err" ;
$query_str        = 0 ;
$hype_cmd_str     = "hype.py ".
                    "  --e_value    $e_value". 
                    "  --crit       $crit ".
                    "  --q_value    $q_value ".
                    "  --p_value    $p_value ".
                    "  --out_file   $hype_file_name ".
                    "  --tsv_file   $ipr_tsv_file ".
                    "  --web_log    $hype_status_file ".
                    "  --ann_source $ann_source ".
                    "  --run_mode   $run_mode ";
if(file_exists($ipr_tsv_file)){
    $gene_list_file        = $_FILES["bg_dist"]["name"];
    $gene_list_tmp_file    = $_FILES["bg_dist"]["tmp_name"];
    $gene_list_file_error  = $_FILES["bg_dist"]["error"];
    $gene_list_target_file = "./$job_id/$job_id.$uuid.bg.idlist";
    if (move_uploaded_file($gene_list_tmp_file, $gene_list_target_file)) {
        $query_str = $query_str + 0 ;
        }
    else{
        $query_str = $query_str + 1 ;
        }
    $hype_cmd_str .= "--bg_gene_list $gene_list_target_file ";
    $gene_set_file        = $_FILES["test_dist"]["name"];
    $gene_set_tmp_file    = $_FILES["test_dist"]["tmp_name"];
    $gene_set_file_error  = $_FILES["test_dist"]["error"];
    $gene_set_target_file = "./$job_id/$job_id.$uuid.set.idlist";
    if (move_uploaded_file($gene_set_tmp_file, $gene_set_target_file)) {
        $query_str = $query_str + 0 ;
        }
    else{
        $query_str = $query_str + 2 ;
        }
    $hype_cmd_str .= "--sub_gene_list $gene_set_target_file ";
    }
else{
    $query_str = $query_str + 4 ;
    }
if($query_str == 0){
    shell_exec("python3 $hype_cmd_str > $hype_log_file 2> $hype_err_file & ");
    }
$xml_str  = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n".
    "<hype>\n".
    "  <query_str>$query_str</query_str>\n".
    "  <job_id>$job_id</job_id>\n".
    "  <uuid>$uuid</uuid>\n".
    "  <ann_source>$ann_source</ann_source>\n".
    "  <run_mode>$run_mode</run_mode>\n".
    "  <crit>$crit</crit>\n".
    "  <e_value>$e_value</e_value>\n".
    "  <p_value>$p_value</p_value>\n".
    "  <q_value>$q_value</q_value>\n".
    "  <hype_cmd_str>$hype_cmd_str</hype_cmd_str>\n".
    "</hype>\n";
print $xml_str;
?>