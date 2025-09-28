const sendData=(path,data)=>{
    console.log(data);
    fetch(path,{
        method: 'post',
        headers: new Headers({'Content-Type': 'application/JSON'}),
        body:JSON.stringify(data)
    })
    .then(res=>res.json())
    .then(data=>processData(data));
}
const processData=(data)=>{
    loader.style.display='null';
    if(data.alert){
        showFormError(data.alert);
    }
}



const showFormError=(err)=>{
    let errorFile=document.querySelector('.error');
    errorFile.innerHTML=err;
    errorFile.classList.add('show')
}