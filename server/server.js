import express from "express";
import bcrypt from "bcrypt";

const app=express();

app.use(express.static("public"));
app.use(express.json())

app.get('/',(req,res)=>{
    res.sendFile("index.html",{root: "public"})
})

app.get('/signup',(req,res)=>{
    res.sendFile("signup.html",{root: "public"})
})
app.post('/signup',(req,res)=>{
    const {email,password}=req.body;
})
if(!email.length){
    res.json({'alert':'Enter your email'});
}else if(password.length<11){
    res.json({'alert':'Password must be 11 letters long'});
}

app.get('/404',(req,res)=>{
    res.sendFile("404.html",{root: "public"})
})

app.use((req,res)=>{
    res.redirect('/404')
})

app.listen(3000, ()=>{
    console.log('listening on port 3000');
})


