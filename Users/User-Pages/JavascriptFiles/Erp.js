function ShowQuickBooksServices(){
  document.getElementById('ErpCard').style.display ='none';         
  document.getElementById('QuickBooks-services').style.display ='block';   
  document.getElementById('erptext').style = "margin-top:-20px"         
  document.getElementById('Oracle-services').style.display ='none';                                                  
}
function showErp(){
  document.getElementById('ErpCard').style.display ='block';         
  document.getElementById('QuickBooks-services').style.display ='none';  
  document.getElementById('Excel-services').style.display ='none';       
  document.getElementById('erptext').style = "margin-top:0px"    
  document.getElementById('Oracle-services').style.display ='none';                                               
}

function ShowExcelServices(){
  document.getElementById('ErpCard').style.display ='none';         
  document.getElementById('QuickBooks-services').style.display ='none';        
  document.getElementById('Excel-services').style.display ='block';     
  document.getElementById('Oracle-services').style.display ='none';                                         
}

function ShowOracleServices(){
    document.getElementById('ErpCard').style.display ='none';         
    document.getElementById('QuickBooks-services').style.display ='none';         
    document.getElementById('Oracle-services').style.display ='block';                
    document.getElementById('erptext').style = "margin-top:-40px"                          
}