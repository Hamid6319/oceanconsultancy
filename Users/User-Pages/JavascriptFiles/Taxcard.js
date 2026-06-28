function showpakservices(){
    document.getElementById('pakcard').style.display='none'
    document.getElementById('uk-services').style.display='none'
    document.getElementById('USAServices').style.display='none'

    document.getElementById('PakServices').style.display='block'
    document.getElementById('Taxtext').style = 'margin-top:-30px'
  
}


function showtaxcard(){
    document.getElementById('pakcard').style.display='block'
    document.getElementById('PakServices').style.display='none'
    document.getElementById('Taxtext').style = 'margin-top:30px'
    document.getElementById('uk-services').style.display='none'
    document.getElementById('USAServices').style.display='none'

}

function showpukservices(){
    document.getElementById('pakcard').style.display='none'
    document.getElementById('uk-services').style.display='block'
    document.getElementById('USAServices').style.display='none'
    document.getElementById('Taxtext').style = 'margin-top:-30px'
    document.getElementById('PakServices').style.display='none'
}
function showusasservices(){
    document.getElementById('pakcard').style.display='none'
    document.getElementById('uk-services').style.display='none'
    document.getElementById('USAServices').style.display='block'
    document.getElementById('PakServices').style.display='none'
}

function showBusinessServices(){
      document.getElementById('Businesstax-Services').style.display='block'
            document.getElementById('Businesstax-Services').style = 'margin-top:-25px '
       document.getElementById('EmloyementTaxReturn-Services').style.display='none'
           document.getElementById('usaservicesheading').style.display='none' 
           document.getElementById('usadiv').style.display='none'
             document.getElementById('usaservicetext').style = 'margin-top:-25px ; margin-left:25px ; font-size:20px'
} 
function showEmployementServices(){
    document.getElementById('Businesstax-Services').style.display='none'
     document.getElementById('EmloyementTaxReturn-Services').style.display='block'
          document.getElementById('EmloyementTaxReturn-Services').style = 'margin-top:-25px '
    
             document.getElementById('usaservicesheading').style.display='none'
           document.getElementById('usadiv').style.display='none'
                      document.getElementById('usaservicetext').style = 'margin-top:-25px ; margin-left:25px ; font-size:20px'
} 
function ShowTax(){
        document.getElementById('usaservicesheading').style.display='block'
           document.getElementById('usadiv').style.display='block'

               document.getElementById('Businesstax-Services').style.display='none'
     document.getElementById('EmloyementTaxReturn-Services').style.display='none'
}