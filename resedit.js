
document.querySelectorAll('.navbar .nav-link').forEach(link => {
  link.classList.remove('active');
});

// Add active class to current page link
const currentPage = window.location.pathname;
document.querySelectorAll('.navbar .nav-link').forEach(link => {
  if(link.getAttribute('href') === currentPage){
    link.classList.add('active');
  }
});

plz=()=>{
    const section = document.querySelector(".nim"),

closeBtn = document.querySelector(".close-btn");
section.classList.add("active");
overlay = document.querySelector(".overlay"),
overlay.addEventListener("click", () =>
section.classList.remove("active")
);
closeBtn.addEventListener("click", () =>
section.classList.remove("active")
);
}
ajaxa=(p,id)=>{
  
  dd=document.getElementsByTagName("input")
  let fname=dd[0].value.trim();
  let lname=dd[1].value.trim();
  var street   = document.getElementById("street").value;
    var district = document.getElementById("district").value;
  let num=dd[3].value.trim();
  let quantity= dd[4].value.trim();
    

      if(fname!=="" && (lname!=="")&&(street.trim()!=="")&&(district.trim()!=="")&&(quantity!=="")){
            

            console.log(fname)
            console.log(lname)
            console.log(street)
            console.log(district)
            console.log(p);
                console.log(id)
                console.log(quantity)

          if (num.length!==10||isNaN(num) || !Number.isInteger(parseFloat(num))) {
            alert("enter a valid phone number");
                }else if(num.length >30 ||isNaN(num) || !Number.isInteger(parseFloat(num))){
                  alert("enter a valid quantity less than 30");
                }
                 else {
                      var par= "clientfname="+encodeURIComponent(fname)+"&clientlname="+encodeURIComponent(lname)+"&street="+encodeURIComponent(street)+"&district="+encodeURIComponent(district)+"&contact="+encodeURIComponent(num)+"&price="+encodeURIComponent(p)+"&fish_id="+encodeURIComponent(id)+"&quantity="+encodeURIComponent(quantity);
                     const b= new XMLHttpRequest()
                     b.open("POST","formsender.php",true)
                     b.setRequestHeader('content-type','application/x-www-form-urlencoded')
                     b.send(par)
                     b.onload=()=>{
               if (b.readyState === 4 && b.status === 200) {
               console.log(num);
                bb=document.getElementsByClassName("order-close")
                
                bb[0].click()
                   plz()
                 }
                   
                }
                 }
      }
      else{
        console.log("error")
        alert("err")
      }
 }