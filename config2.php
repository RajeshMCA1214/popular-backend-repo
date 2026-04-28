<?php
/*ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);*/
date_default_timezone_set('Asia/Kolkata');
/*   Global Variables   */
	if(!defined('DS'))
		define('DS',DIRECTORY_SEPARATOR);

	if(!defined("_MAINSITEPATH_"))
		define("_MAINSITEPATH_",dirname(__FILE__).DS);

    $config['SiteGlobalPath']		= "http://localhost/popular/";
    $config['SiteLocalPath']		= _MAINSITEPATH_ ;
	$config['SiteClassPath']		= $config['SiteLocalPath'].'includes'.DS.'classes'.DS;
	$config['SiteImagePath']		= $config['SiteLocalPath'].'images'.DS.'icons'.DS;
	$config['LogoImagePath']		= $config['SiteLocalPath'].'img'.DS.'CustomerLogo'.DS;
	$config['UserImagePath']		= $config['SiteLocalPath'].'file'.DS.'TextFilePath'.DS;
	$config['StockFilePath']		= $config['SiteLocalPath'].'file'.DS.'StockCSVFilePath'.DS;
	$config['DayBookPath']		    = $config['SiteLocalPath'].'file'.DS.'DayBookFile'.DS;
	$config['TranportUploadPath']	= $config['SiteLocalPath'].'file'.DS.'TransportFiles'.DS;
	$config['EmployeeUploadPath']	= $config['SiteLocalPath'].'file'.DS.'EmployeeFiles'.DS;
	$config['FormUploadPath']		= $config['SiteLocalPath'].'file'.DS.'FormFiles'.DS;
	$config['TaxUploadPath']	= $config['SiteLocalPath'].'file'.DS.'TransportFiles'.DS.'TaxDocuments'.DS;
	$config['PermitUploadPath']	= $config['SiteLocalPath'].'file'.DS.'TransportFiles'.DS.'PermitDocuments'.DS;
	$config['SLDUploadPath']	= $config['SiteLocalPath'].'file'.DS.'TransportFiles'.DS.'SLDDocuments'.DS;
	$config['InsuranceUploadPath']	= $config['SiteLocalPath'].'file'.DS.'TransportFiles'.DS.'InsuranceDocuments'.DS;
	$config['FcUploadPath']	= $config['SiteLocalPath'].'file'.DS.'TransportFiles'.DS.'FcDocuments'.DS;
	$config['PollutionUploadPath']	= $config['SiteLocalPath'].'file'.DS.'TransportFiles'.DS.'PollutionDocuments'.DS;
	$config['RcUploadPath']	= $config['SiteLocalPath'].'file'.DS.'TransportFiles'.DS.'RcDocuments'.DS;
	$config['KYCUploadPath']	= $config['SiteLocalPath'].'file'.DS.'EmployeeFiles'.DS.'KYCDocuments'.DS;
	//$config['FamilyUploadPath']	= $config['SiteLocalPath'].'file'.DS.'EmployeeFiles'.DS.'FamilyDocuments'.DS;
	//$config['SalaryUploadPath']	= $config['SiteLocalPath'].'file'.DS.'EmployeeFiles'.DS.'SalaryDocuments'.DS;
	$config['BankUploadPath']	= $config['SiteLocalPath'].'file'.DS.'EmployeeFiles'.DS.'BankDocuments'.DS;
	$config['OutStandingPath']		= $config['SiteLocalPath'].'file'.DS.'OutstandingFile'.DS;
	$config['MaterialImagePath']	= $config['SiteLocalPath'].'img'.DS.'MaterialImages'.DS;
	$config['CompanyLogoPath']	    = $config['SiteLocalPath'].'images'.DS.'CompanyLogo'.DS;
	$config['UserImageUpload']	    = $config['SiteLocalPath'].'file'.DS.'UserProfile'.DS;
	$config['PurchaseUploadPath']	= $config['SiteLocalPath'].'file'.DS.'PurchaseDocuments'.DS;
	$config['SiteLink']				= "<a href='".$config['SiteGlobalPath']."'>devendra.in</a>";
	

/*   Global Site Variables   */
	$config['SiteTitle']	  	= "Galaxy Software";
	$config['SiteMail']			= "support@starlabels.com";
	$config['AdminMail']		= "admin@starlabels.com";
	$config['SiteName']			= "www.devendra.in";

	$config['DBHost']		= "localhost";
	$config['DBUser']		= "root";
	$config['DBPassword']	= "";
	$config['DBName']		= "tasca_popular";
	
	define('DB_HOST', 'localhost');
    define('DB_USER', 'root');
    define('DB_PASSWORD', '');
    define('DB_DATABASE', 'tasca_popular');
?>