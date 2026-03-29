<html>
	<body>
		<table>
<?php
	// Read files in folder
	$folderFiles = scandir(getcwd()."/files/");
	
	if ($folderFiles) {
		for ($i = 0; $i < count($folderFiles); $i++)
		{
			?>
			<tr>
				<td><?php echo $folderFiles[$i]; ?></td>
				<td><button onclick="showFile('<?php echo $folderFiles[$i]; ?>')">Show</button></td>
				<td><button onclick="downloadFile('<?php echo $folderFiles[$i]; ?>')">Download </button></td>	
			</tr>
			<?php
		}
	}
?>
		</table>
	
		<script>
			function showFile(filename) {
				window.location.href = "process.php?file="+filename+"&act=show";
				//console.log("Showing /files/"+filename);
			}

			function downloadFile(filename) {
				console.log("Downloading /files/"+filename);
				window.location.href = "process.php?file="+filename+"&act=download";
			}
		</script>
	</body>
</html>
