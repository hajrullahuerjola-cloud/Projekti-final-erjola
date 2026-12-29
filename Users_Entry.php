<?php
$id = isset($_GET['rs_id']) ? (int)$_GET['rs_id'] : 0;
$opr = $_GET['opr'] ?? "";
$msg = "";

if (isset($_POST['btn_sub'])) {
    $username = trim($_POST['usertxt'] ?? "");
    $plainPassword = $_POST['pwdtxt'] ?? "";
    $passwordHash = $plainPassword !== ""
        ? password_hash($plainPassword, PASSWORD_DEFAULT)
        : false;
    $type = trim($_POST['typetxt'] ?? "");
    $note = trim($_POST['notetxt'] ?? "");

    if ($username === "" || $passwordHash === false) {
        $msg = "Username and a valid password are required.";
    } else {
        $stmt = $conn->prepare(
            "INSERT INTO users_tbl (username, password, type, note) VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("ssss", $username, $passwordHash, $type, $note);
        $stmt->execute();
        $stmt->close();
        $_SESSION['flash_notice'] = "Regjistrimi u shtua me sukses.";
    }
}

if (isset($_POST['btn_upd'])) {
    $username = trim($_POST['usertxt'] ?? "");
    $newPassword = $_POST['pwdtxt'] ?? "";
    $type = trim($_POST['typetxt'] ?? "");
    $note = trim($_POST['notetxt'] ?? "");

    $stmt = $conn->prepare("SELECT password FROM users_tbl WHERE u_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $existingUser = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$existingUser || $username === "") {
        $msg = "User record not found or username is empty.";
    } else {
        $passwordHash = $newPassword !== ""
            ? password_hash($newPassword, PASSWORD_DEFAULT)
            : $existingUser['password'];
        if ($passwordHash === false) {
            throw new RuntimeException("Could not securely hash the user password.");
        }
        $stmt = $conn->prepare(
            "UPDATE users_tbl SET username = ?, password = ?, type = ?, note = ? WHERE u_id = ?"
        );
        $stmt->bind_param("ssssi", $username, $passwordHash, $type, $note, $id);
        $stmt->execute();
        $stmt->close();
        header("Location: ?tag=view_users");
        exit();
    }
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
<link rel="stylesheet" type="text/css" href="css/style_entry.css?v=20261229" />
</head>

<body>
<?php
if($opr=="upd")
{
	$sql_upd=mysql_query("SELECT * FROM users_tbl WHERE u_id=$id");
	$rs_upd=mysql_fetch_array($sql_upd);
?>
	<div id="top_style">
        <div id="top_style_text">
        Users Entry
        </div><!-- end of top_style_text-->
       <div id="top_style_button"> 
       		<form method="post">
            	<a href="?tag=view_users"><input type="button" name="btn_view" value="Back"  title="Back" id="button_view" style="width:70px;"  /></a>
             
       		</form>
       </div><!-- end of top_style_button-->
</div><!-- end of top_style-->

<div id="style_informations">
	<form method="post">
    	<div>
    	<table border="0" cellpadding="4" cellspacing="0">
        
            <tr>
            	<td>Username </td>
            	<td>
                	<input type="text" name="usertxt" id="textbox" value="<?php echo htmlspecialchars($rs_upd['username']); ?>" required />
                </td>
            </tr>
            
            <tr>
            	<td>Password</td>
            	<td>
                	<input type="password" name="pwdtxt" id="textbox" placeholder="Lëre bosh për ta mbajtur aktualin" autocomplete="new-password" />
                </td>
            </tr>
            
            <tr>
            	<td>Type</td>
            	<td>
                	<input type="text" name="typetxt" id="textbox" value="<?php echo htmlspecialchars($rs_upd['type']); ?>" required />
                </td>
            </tr>
            
            <tr>
            	<td>Note</td>
                <td>
                	<textarea name="notetxt" cols="23" rows="5"><?php echo $rs_upd['note'];?></textarea>
                </td>
            </tr>
            
            <tr>
                <td colspan="2">
                	<input type="reset" value="Cancel" id="button-in"/>
                	<input type="submit" name="btn_upd" value="Update" id="button-in"  />
                </td>
            </tr>
        </table>

   </div>
    </form>

</div><!-- end of style_informatios -->

<?php	
}
else
{
?>
	<div id="top_style">
        <div id="top_style_text">
        Users Entry
        </div><!-- end of top_style_text-->
       <div id="top_style_button"> 
       		<form method="post">
            	<a href="?tag=view_users"><input type="button" name="btn_view" value="View_Users"  title="View Users" id="button_view" style="width:120px;"  /></a>
             
       		</form>
       </div><!-- end of top_style_button-->
</div><!-- end of top_style-->

<div id="style_informations">
	<form method="post">
    	<div>
    	<table border="0" cellpadding="4" cellspacing="0">
        
            <tr>
            	<td>Username </td>
            	<td>
                	<input type="text" name="usertxt" id="textbox" required />
                </td>
            </tr>
            
            <tr>
            	<td>Password</td>
            	<td>
                	<input type="password" name="pwdtxt" id="textbox" autocomplete="new-password" required />
                </td>
            </tr>
            
            <tr>
            	<td>Type</td>
            	<td>
                	<input type="text" name="typetxt" id="textbox" required />
                </td>
            </tr>
            
            <tr>
            	<td>Note</td>
                <td>
                	<textarea name="notetxt" cols="23" rows="5"></textarea>
                </td>
            </tr>
            
            <tr>
                <td colspan="2">
                	<input type="reset" value="Cancel" id="button-in"/>
                	<input type="submit" name="btn_sub" value="Add Now" id="button-in"  />
                </td>
            </tr>
        </table>

   </div>
    </form>

</div><!-- end of style_informatios -->

<?php
}
?>
</body>
</html>