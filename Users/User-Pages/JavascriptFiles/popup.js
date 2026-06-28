function OpenNewPopup(){
   document.getElementById("confirmationPopup").style.display="none"  
   document.getElementById("NewPopup").style.display="block"                                       
}
function closeNewPopup(){
       document.getElementById("confirmationPopup").style.display="block"  
   document.getElementById("NewPopup").style.display="none"                                                        
}
function emailPopup(){
   document.getElementById("confirmationPopup").style.display="none"  
   document.getElementById("NewPopup").style.display="none"   
   document.getElementById("EmailPopup").style.display="block"        
}
function backpopup(){
   document.getElementById("NewPopup").style.display="block" 
   document.getElementById("EmailPopup").style.display="none"  
}
function GoToBack(){
   document.getElementById("confirmationPopup").style.display="block"  
   document.getElementById("NewPopup").style.display="none"   
}


function  AllPdfOpen() {
   document.getElementById("All_Pdf_Popup").style.display="block" 
}

function CompletedPDFServices() {
   document.getElementById("CompletedServices").style.display="block" 
}


