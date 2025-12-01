<form action="{{ route('animales.store') }}" method="POST">
    <!-- token de seguridad que se debe incluir en formularios -->
    @csrf
        <h2>Registrar Mascota</h2> 

        <label for="nombre">Nombre</label>
        <input type="text" id="nombre" name="nombre" required>

        <label for="edad">Edad</label>
        <input type="text" id="edad" name="edad" required>

        <label for="peso">Peso</label>
        <input type="text" id="peso" name="peso" required>

        <label for="tipo">Tipo de mascota</label>
        <select id="tipo" name="tipo" required>
            <option value="">--Selecciona una mascota--</option>
            <option value="perro">Perro</option>
            <option value="gato">Gato</option>
            <option value="conejo">Conejo</option>
            <option value="pajaro">Pájaro</option>
        </select>

        <input type="submit" value="Registrar">
    </form>