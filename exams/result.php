<?php
session_start();
?>

<?php 
require 'config.php';
if(!empty($_SESSION['name'])){
    $answer=0;
    $right_answer=0;
    $wrong_answer=0;
    $unanswered=0; 
    $score = 0;
	$grade = '';
   $keys=array_keys($_POST);
   $order=join(",",$keys);
   
   //$query="select * from questions id IN($order) ORDER BY FIELD(id,$order)";
  // echo $query;exit;
   
   $response=mysqli_query($con, "select id, answer from questions where id IN($order) ORDER BY FIELD(id,$order)") ;
    
   while($result=mysqli_fetch_array($response)){
       if($result['answer']==$_POST[$result['id']]){
               $right_answer++;
           }else if($_POST[$result['id']]==5){
               $unanswered++;
           }
           else{
               $wrong_answer++;
           }
   }
   $score = ($right_answer * 100)/($right_answer+$wrong_answer+$unanswered);
   if (($score >=70) && ($score < 80)){
          $grade = "Moderate Proficient";
	}elseif ($score >=80) {
          $grade = "Proficient";
    }elseif ($score <70) {
          $grade = "Fail - Try Again";
    }		 
    	
   $name=$_SESSION['name'];   

   mysqli_query($con,"Update users SET score ='$score', grade='$grade'  where user_name='$name'");
?>
<!DOCTYPE html>
<html>
    <head>
        <title>Banking</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <!-- Bootstrap -->
        <link href="/bnk/exams/css/bootstrap.min.css" rel="stylesheet" media="screen">
        <link href="/bnk/exams/css/style.css" rel="stylesheet" media="screen">
        <!-- HTML5 shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!--[if lt IE 9]>
        <script src="../../assets/js/html5shiv.js"></script>
        <script src="../../assets/js/respond.min.js"></script>
        <![endif]-->

    </head>
    <body>
        <header>
            <p class="text-center">
			   <?php
				    $categ = '';
				?>
               <h3> Welcome &nbsp; <?php 
                if(!empty($_SESSION['name'])){
                    echo $_SESSION['name'];
                }?>
                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
				&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
				&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Your
				<?php echo $_SESSION['categ'];?>			
					    Exam Result</h3>
            </p>
        </header>
        <div class="container result">
            <div class="row"> 
                    <div class='result-logo'>
                            <img src="image/Quiz_result.png" class="img-responsive"/>
                    </div>    
           </div>  
           <hr style="height:2px;border:none;color:#333;background-color:#333;" />
           <div class="row"> 
                  <div class="col-xs-18 col-sm-9 col-lg-9"> 
                    <div class='result-logo1'>
                            <img src="image/cat.GIF" class="img-responsive"/>
                    </div>
                  </div>
                  
                  <div class="col-xs-6 col-sm-3 col-lg-3"> 
                     <a href="<?php echo BASE_PATH;?>" class='btn btn-success'>Start new Quiz!!!</a>                   
                     <a href="<?php echo 'http://localhost:8070/bnk/exams/logout.php';?>" class='btn btn-success'>Logout</a>
                   
                       <div style="margin-top: 30%">
                        <p>Total no. of right answers        : <span class="answer"><?php echo $right_answer;?></span></p>
                        <p>Total no. of wrong answers        : <span class="answer"><?php echo $wrong_answer;?></span></p>
                        <p>Total no. of Unanswered Questions : <span class="answer"><?php echo $unanswered;?></span></p> 
                        <p>Your Score                        : <span class="answer"><?php echo $score;?>%</span></p>
                        <p>Your Grade                        : <span class="answer"><?php echo $grade;?></span></p>								
                       </div> 
                   
                   </div>
                    
            </div>    
			<hr style="height:2px;border:none;color:#333;background-color:#333;" />
            <div class="row">    
                    
            </div>
        </div>
        <footer>
            <p class="text-center" id="foot">
                &copy; <a href="" target="_blank">BNK Academy </a>2013
            </p>
        </footer>
        <!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->
        <script src="/bnk/exams/js/jquery-1.10.2.min.js"></script>
        <script src="/bnk/exams/js/bootstrap.min.js"></script>

        <!-- Include all compiled plugins (below), or include individual files as needed -->
        <script src="/bnk/exams/js/jquery.validate.min.js"></script>

        

    </body>
</html>
<?php }else{
    
 header( 'Location: http://localhost:8070/bnk/index.php' ) ;
      
}?>