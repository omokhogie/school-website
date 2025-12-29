
$school = 'INSERT INTO school (mat_no, school1, school2, school3, school4, school5) 
VALUES ($1, $2, $3, $4, $5, $6)';
$re2 = pg_query_params($connection, $school, array($mat_no, $school_p1, $school_p2, $school_p3, $school_p4, $school_p5));
if ($re3) {
    echo "succfull3";
}else{
    echo "not succfull3"; 
}
// ....................

$course = 'INSERT INTO course (mat_no, course1, courset2, course3, course4, course5) 
VALUES ($1, $2, $3, $4, $5, $6)';
$re4 = pg_query_params($connection, $course, array($mat_no, $cor1, $cor2, $cor3, $cor4, $cor5));
if($re4){
    echo "succfull4";
 }else{
    echo "not succfull4"; 
}
// ...................................

$dues = 'INSERT INTO dues (mat_no, faculty1, facultyt2, faculty3, faculty4, faculty5, department1, department2, department3, department4, department5) 
VALUES ($1, $2, $3, $4, $5, $6, $7, $8, $9, $10, $11)';
$re5 = pg_query_params($connection, $dues, array($mat_no, $dues1, $dues3, $dues5, $dues7, $dues9, $dues2, $dues4, $dues6, $dues8, $dues10));
 if($re5){
    echo "succfull5";
 }else{
    echo "not succfull5"; 
}

// ........................................
$all='INSERT INTO team(
mat_no,card1,cardt2,card3,
card4,card5,lib1,lib2,lib3,
lib4,lib5,recepit)VALUES ($1,$2,$3,$4,$5,$6,$7,$8,$9,$10,$11,$12)';
$re6=pg_query_params($connection,$all,array( $mat_no,$card1, $card2, $card3, $card4, $card5,
$lib1,$lib2,$lib3,$lib4,$lib5,$both));
if($re5){
    echo "succfull6";
}else{
    echo "not succfull6"; 
}