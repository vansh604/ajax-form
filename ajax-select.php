<?php
$conn=mysqli_connect("localhost","root","","vansh");
if(!$conn){ die("Connection Failed"); }

/* DELETE */
if(isset($_POST['delete_id'])){
$id=intval($_POST['delete_id']);
echo mysqli_query($conn,"DELETE FROM saharanpur WHERE id=$id")?"success":"error";
exit;
}

/* INSERT */
if(isset($_POST['name']) && !isset($_POST['update_id'])){

$name=$_POST['name'];
$number=$_POST['number'];
$gmail=$_POST['gmail'];
$gender=$_POST['gender'];
$college=$_POST['college'];

$files=[];
if(isset($_FILES['files'])){
for($i=0;$i<count($_FILES['files']['name']);$i++){

$fn=$_FILES['files']['name'][$i];
$tmp=$_FILES['files']['tmp_name'][$i];

if($fn!=""){
move_uploaded_file($tmp,"upload/".$fn);
$files[]=$fn;
}
}
}

$fileData=implode(",",$files);

if(mysqli_query($conn,"INSERT INTO saharanpur(name,number,gmail,gender,college,file)
VALUES('$name','$number','$gmail','$gender','$college','$fileData')")){

$id=mysqli_insert_id($conn);

echo json_encode([
"status"=>"success",
"id"=>$id,
"name"=>$name,
"number"=>$number,
"gmail"=>$gmail,
"gender"=>$gender,
"college"=>$college,
"file"=>$fileData
]);

}else{
echo json_encode(["status"=>"error"]);
}

exit;
}

/* UPDATE */
if(isset($_POST['update_id'])){

$id=intval($_POST['update_id']);
$name=$_POST['name'];
$number=$_POST['number'];
$gmail=$_POST['gmail'];
$gender=$_POST['gender'];
$college=$_POST['college'];
$oldFiles=$_POST['oldFiles'];

$files=[];
if(isset($_FILES['files'])){
for($i=0;$i<count($_FILES['files']['name']);$i++){

$fn=$_FILES['files']['name'][$i];
$tmp=$_FILES['files']['tmp_name'][$i];

if($fn!=""){
move_uploaded_file($tmp,"upload/".$fn);
$files[]=$fn;
}
}
}

$fileData=!empty($files)?implode(",",$files):$oldFiles;

echo mysqli_query($conn,"UPDATE saharanpur SET
name='$name',
number='$number',
gmail='$gmail',
gender='$gender',
college='$college',
file='$fileData'
WHERE id='$id'")?"Record Updated":"Update Failed";

exit;
}

/* FETCH */
if(isset($_GET['fetch_id'])){
$id=intval($_GET['fetch_id']);
$res=mysqli_query($conn,"SELECT * FROM saharanpur WHERE id=$id");
echo json_encode(mysqli_fetch_assoc($res));
exit;
}
?>

<html>
<head>

<title>AJAX CRUD With Validation</title>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

<style>

table,th,td{
border:1px solid black;
border-collapse:collapse;
padding:10px;
text-align:center;
}

a{
cursor:pointer;
color:blue;
}

.error{
color:red;
font-size:13px;
}

.valid{
border:2px solid green;
}

.invalid{
border:2px solid red;
}

#updateDiv{
margin-top:20px;
padding:15px;
border:2px solid black;
background:#eef;
}

</style>

</head>

<body>

<h2>Add Student</h2>

<form id="myForm" enctype="multipart/form-data">

Name:
<input type="text" id="name" name="name">
<span class="error" id="nameErr"></span>

<br><br>

Number:
<input type="text" id="number" name="number">
<span class="error" id="numErr"></span>

<br><br>

Gmail:
<input type="text" id="gmail" name="gmail">
<span class="error" id="gmailErr"></span>

<br><br>

Gender:

<label>
<input type="radio" name="gender" value="male">Male
</label>

<label>
<input type="radio" name="gender" value="female">Female
</label>

<span class="error" id="genderErr"></span>

<br><br>

College:

<select id="college" name="college">

<option value="">Select</option>
<option value="IPS">IPS</option>
<option value="HGI">HGI</option>
<option value="KIEM">KIEM</option>

</select>

<span class="error" id="collegeErr"></span>

<br><br>

Files:

<input type="file" id="files" name="files[]" multiple>

<span class="error" id="fileErr"></span>

<br><br>

<input type="submit" value="Add Student">

</form>

<div id="msg"></div>

<hr>

<h2>Students Table</h2>

<table width="100%">

<tr>
<th>ID</th>
<th>Name</th>
<th>Number</th>
<th>Gmail</th>
<th>Gender</th>
<th>College</th>
<th>Files</th>
<th>Delete</th>
<th>Update</th>
</tr>

<?php
$res=mysqli_query($conn,"SELECT * FROM saharanpur");
while($r=mysqli_fetch_assoc($res)){
?>

<tr id="row-<?php echo $r['id']; ?>">

<td><?php echo $r['id']; ?></td>
<td class="name"><?php echo $r['name']; ?></td>
<td class="number"><?php echo $r['number']; ?></td>
<td class="gmail"><?php echo $r['gmail']; ?></td>
<td class="gender"><?php echo $r['gender']; ?></td>
<td class="college"><?php echo $r['college']; ?></td>
<td><?php echo $r['file']; ?></td>

<td>
<a class="delete-btn" data-id="<?php echo $r['id']; ?>">Delete</a>
</td>

<td>
<a class="update-btn" data-id="<?php echo $r['id']; ?>">Update</a>
</td>

</tr>

<?php } ?>

</table>

<h2>Update Student</h2>
<div id="updateDiv"></div>

<script>

/* REAL TIME VALIDATION */

$("#name").keyup(function(){

let val=$(this).val();
let regex=/^[A-Za-z\s]+$/;

if(val=="" || !regex.test(val)){
$("#nameErr").text("Only letters allowed");
$(this).addClass("invalid").removeClass("valid");
}else{
$("#nameErr").text("");
$(this).addClass("valid").removeClass("invalid");
}

});

$("#number").keyup(function(){

let val=$(this).val();

if(!/^\d{10}$/.test(val)){
$("#numErr").text("Enter 10 digit number");
$(this).addClass("invalid").removeClass("valid");
}else{
$("#numErr").text("");
$(this).addClass("valid").removeClass("invalid");
}

});

$("#gmail").keyup(function(){

let val=$(this).val();

if(!/^[^ ]+@[^ ]+\.[a-z]{2,3}$/.test(val)){
$("#gmailErr").text("Invalid Email");
$(this).addClass("invalid").removeClass("valid");
}else{
$("#gmailErr").text("");
$(this).addClass("valid").removeClass("invalid");
}

});

$("input[name='gender']").change(function(){

if($("input[name='gender']:checked").length==0){
$("#genderErr").text("Select gender");
}else{
$("#genderErr").text("");
}

});

$("#college").change(function(){

if($(this).val()==""){
$("#collegeErr").text("Select college");
}else{
$("#collegeErr").text("");
}

});

$("#files").change(function(){

if(this.files.length==0){
$("#fileErr").text("Upload file");
}else{
$("#fileErr").text("");
}

});


/* ADD */

$("#myForm").submit(function(e){

e.preventDefault();

let fd=new FormData(this);

$.ajax({

url:"",
type:"POST",
data:fd,
contentType:false,
processData:false,

success:function(res){

let data=JSON.parse(res);

if(data.status=="success"){

$("#msg").html("<span style='color:green'>Record Added</span>");

let row=`<tr id="row-${data.id}">
<td>${data.id}</td>
<td class="name">${data.name}</td>
<td class="number">${data.number}</td>
<td class="gmail">${data.gmail}</td>
<td class="gender">${data.gender}</td>
<td class="college">${data.college}</td>
<td>${data.file}</td>
<td><a class="delete-btn" data-id="${data.id}">Delete</a></td>
<td><a class="update-btn" data-id="${data.id}">Update</a></td>
</tr>`;

$("table").append(row);

$("#myForm")[0].reset();

}

}

});

});


/* DELETE */

$(document).on("click",".delete-btn",function(){

if(confirm("Delete this record?")){

let id=$(this).data("id");

$.post("",{delete_id:id},function(res){

if(res=="success"){
$("#row-"+id).fadeOut();
}

});

}

});


/* LOAD UPDATE */

$(document).on("click",".update-btn",function(){

let id=$(this).data("id");

$.getJSON("",{fetch_id:id},function(data){

let html=`<form id="updateForm" enctype="multipart/form-data">

<input type="hidden" name="update_id" value="${data.id}">

Name:
<input type="text" name="name" value="${data.name}">
<br><br>

Number:
<input type="text" name="number" value="${data.number}">
<br><br>

Gmail:
<input type="text" name="gmail" value="${data.gmail}">
<br><br>

Gender:

<label><input type="radio" name="gender" value="male" ${data.gender=="male"?"checked":""}>Male</label>
<label><input type="radio" name="gender" value="female" ${data.gender=="female"?"checked":""}>Female</label>

<br><br>

College:

<select name="college">

<option value="IPS" ${data.college=="IPS"?"selected":""}>IPS</option>
<option value="HGI" ${data.college=="HGI"?"selected":""}>HGI</option>
<option value="KIEM" ${data.college=="KIEM"?"selected":""}>KIEM</option>

</select>

<br><br>

Files:
<input type="file" name="files[]" multiple>

<br>

Current: ${data.file}

<input type="hidden" name="oldFiles" value="${data.file}">

<br><br>

<input type="submit" value="Update">

</form>`;

$("#updateDiv").html(html);

});

});


/* UPDATE */

$(document).on("submit","#updateForm",function(e){

e.preventDefault();

let fd=new FormData(this);
let id=fd.get("update_id");

$.ajax({

url:"",
type:"POST",
data:fd,
contentType:false,
processData:false,

success:function(res){

$("#msg").html("<span style='color:green'>"+res+"</span>");

let row=$("#row-"+id);

row.find(".name").text(fd.get("name"));
row.find(".number").text(fd.get("number"));
row.find(".gmail").text(fd.get("gmail"));
row.find(".gender").text(fd.get("gender"));
row.find(".college").text(fd.get("college"));

$("#updateDiv").html("");

}

});

});

</script>

</body>
</html>