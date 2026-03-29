<?php
	$action = $_GET["act"];
	$filename = $_GET["file"];	

	if ($action == "show") {
		// Show File
		header("Content-Type: text/html; Location: files/".$filename);
		echo("Showing");
	}
	else if ($action == "download")
	{
		echo("downloadign");
		header("Content-Type: application/randomdownload; Location: files/".$filename);
	}
	echo("The act is ".$action."<br>thefname is ".$filename);
	// header("Location: files/".$filename);
?>
