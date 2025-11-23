<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <ul>
        <li>Exemplos... <ul id='mystuff'>
            <input type="text" name="" id="" value="<h1 style='color:green;'>Olá Mundo...</h1>">
            <input type="text" name="" id="" value="<p style='color:green;'>Olá Mundo...</p>">
            <input type="text" name="" id="" value="<span style='color:green;'>Olá Mundo...</span>">
            <input type="text" name="" id="" value="<div style='background:green;width:100px;border:1px solid black;'>Olá Mundo...</div>">
            <input type="text" name="" id="" value="<h2 style='color:green;'>Olá Mundo...</h2>">
            <input type="text" name="" id="" value="<p style='text-align:center;'>Olá Mundo...</p>">
            <input type="text" name="" id="" value="<p style='padding:50px;'>Olá Mundo...</p>">
            <input type="text" name="" id="" value="<p style='font-size:2em;background:grey;color:white;'>Olá Mundo...</h1>">
            <input type="text" name="" id="" value="<h1 style='text-align:center;'>Olá Mundo...</h1>">
            <input type="text" name="" id="" value="<h1 style='color:green;'>Olá Mundo...</h1>">
        </ul></li>
        <li>
    <div id="html" style="border: 1px solid black;width: 500px; height: 250px; margin: 15px auto;padding: 100px 0 0 0;">
    </div>
    <form style="width: 500px;height: 120px;margin: 0 auto;position:relative;">
        <textarea name="htmlins" id="htmlins" rows="7">desenha o teu html aqui...</textarea>
        <div id="subver">Enviar ecra</div>
    </form>
    </li>
    </ul>
    <script>

        const sub = document.getElementById("subver");
        const ains = document.getElementById("htmlins");
            const verins = document.getElementById("html");
            
        sub.onclick = () =>{
            
            verins.innerHTML = ains.value;
        }
        
    </script>
    <style>
        #html::before{
            content: "Ecra";
            position: relative;
            left:0;
            top:-100px;
            display: block;
            width: 100%;
            height: 100px;
            background: pink;
            color: grey;
            font-size: 5em;
            text-align:center;
        }
        span{
            displaY: none;
        }
        ul{
            list-style: none;
            padding:0;
            margin:0;
            width: 100%;
        }
        li{
            width: 50%;
            float: left;
        }
        li li{
            padding: 15px;
            display: block;
            width: 100%;
        }
li input{
    width: 100%;
    display: block;
    padding: 15px;
    border: none;
    
}
    #subver {
    padding: 20px;
    border: 1px solid black;
    border-radius: 15px;
    font-size: 2em;
    cursor: pointer;
    text-align: center;
}
#htmlins {
    width: 100%;
}
    </style>
</body>
</html>