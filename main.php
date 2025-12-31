<?php
$sessionStatus = session_status();

if ($sessionStatus =! PHP_SESSION_ACTIVE) {
    echo "Session is not active";
    session_start();
}

class servr{
public $serve;
public $pass;
public $user;
public $con;

function __construct($serv='localhost',$pas='',$use='root'){
    $this->serve = $serv;
    $this->pass = $pas;
    $this->user = $use;
    $this->con = mysqli_connect($this->serve,$this->user,$this->pass);
    if(!$this->con){
        echo 'error';
    }
    else{
        echo "<script>console.log('hi')</script>";
    }
}

function display($picture,$desc,$price,$name,$fish_id){
   $p=json_encode($picture);;
   $d=json_encode($desc);
   $n=json_encode($name);
   $pr=$price;
   $id=$fish_id;
//     echo "<div class='bod2'> <img src='{$picture}' alt=''>
//     <div class='bod'>
//     <div class='dsc'>{$d}</div>
//     <div class='price'>{$pr}</div>
//     <input onclick= 'act($pr,$d,$p,$n)' type='submit'class='ral1' >
//     <input class='ral1' value='{$n}' type='hidden'>
//     </div></div>
//  ";
echo "<div class='album py-0 bg-light'>
<div class='container'>
  <div class='row g-4'> <!-- spacing between rows and columns -->

    <div class='col-12 col-md-6 w-100'>
      <div class='card shadow-sm' style='width: 100%; max-width: 400px; display: flex; flex-direction: column;'>

        <!-- Image part -->
        <img src='$picture' class='card-img-top' style='width: 100%; height: 250px; object-fit: contain;' alt='$n'>

        <!-- Info box below image -->
        <div class='card-body d-flex flex-column justify-content-between text-center' style='flex: 1;'>
          <h1 class='card-title mb-3'>$n</h1>
          <div class='d-flex justify-content-between align-items-center'>
            <div class='btn-group'>
              <button type='button' onclick='act($id)' class='btn btn-sm btn-outline-secondary'>View</button>
            </div>
            <small class='text-muted'>$$pr</small>
          </div>
        </div>

      </div>
    </div>

  </div>
</div>
</div>";

}
function play($mm,$desc,$price,$id){
  
    echo "<img src='{$mm}' alt=''>
    <div class='bod'>
    <div class='dsc'>{$desc}</div>
    <div class='price'>{$price}</div>
    <input  class='ral2'>
    <input value='{$id}' type='hidden'>
    </div>

     ";

}
function query($sstm){
    $result = mysqli_query($this->con,$sstm);
    return $result;
}

}

$con = new servr();
?>
<script>
    act=(fish_id)=>{ 
        console.log(fish_id)
         
        window.location.href = "res.php?fish_id=" + fish_id;
}
   
</script>