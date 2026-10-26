{{-- Tela provisória (Arthur) para demonstrar o back-end. O Leandro substitui pelo design final. --}}
<!DOCTYPE html>
<html lang="pt-BR">
<head><meta charset="UTF-8"><title>Breaking Z</title></head>
<body>
<h1>Breaking Z – Método Simplex</h1>
<form method="POST" action="{{ route('simplex.resolver') }}">
    @csrf
    <label>Tipo:
        <select name="tipo"><option value="max">Maximizar</option><option value="min">Minimizar</option></select>
    </label>
    <label>Variáveis: <input type="number" id="n" value="2" min="2" max="6"></label>
    <label>Restrições: <input type="number" id="m" value="3" min="1" max="8"></label>
    <button type="button" onclick="gerar()">Gerar campos</button>
    <div id="campos"></div>
    <button type="submit">Resolver</button>
</form>
<script>
function gerar() {
    const n = +document.getElementById('n').value, m = +document.getElementById('m').value;
    let h = '<h3>Função objetivo (Z)</h3>';
    for (let j = 0; j < n; j++) h += `<input type="number" step="any" name="c[${j}]" required> x${j + 1} `;
    h += '<h3>Restrições</h3>';
    for (let i = 0; i < m; i++) {
        for (let j = 0; j < n; j++) h += `<input type="number" step="any" name="a[${i}][${j}]" required> x${j + 1} `;
        h += `<select name="op[${i}]"><option>&lt;=</option><option>&gt;=</option><option>=</option></select> `;
        h += `<input type="number" step="any" name="b[${i}]" required><br>`;
    }
    document.getElementById('campos').innerHTML = h;
}
gerar();
</script>
</body>
</html>