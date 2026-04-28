<html>

<body>

<style>
i {
    color: blue;
}

</style>



<p>Veja essa sequencia!
    <?php
       $i=1;
    while($i<10){


    
    echo "<span style='color: blue;'>" . $i . "</span>";

    
      $i++;
    
    } ?>
</p>

<form method="POST" action="processar.php">

    <label>Digite seu nome: </label>
    <input type="text" name="nome1">
    <br><br>

    <label>Digite seu Gmail</label>
    <input type="email" name="email">

    <br><br>

    <label>Confirme sua data de nascimento:</label>
    <input type="date" name="numero">
    <br><br>

    <label>Me conte sua banda favotita</label>
    <input type="text" name ="band">
    <br><br>

    <label>Me conte sua musica favorita</label>
    <input type="text" name ="musc">
    <br><br>

    <label>Me conte uma curiosidade sobre você</label>
    <input type="text" name="curi">
    <br><br>

    <label>Digite sua senha:</label>
    <input type="password" name="sen">
    <br><br>

    <label>Confirme sua senha</label>
    <input type="password" name="conf">
    <br><br>

 

    <button type="submit">Enviar</button>
    <button type="reset">Resetar</button> 

</form>

</body>
</html>