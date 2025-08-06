import 'package:flutter/material.dart';

void main() {
  meusDados();
  estruturasDeCOntrole();
  print(apresentarAluno("Kelvin", 19, true));
  listasEMapas();
  runApp(const MyApp());
}

void meusDados() {
  int idade = 19;
  double altura = 1.65;
  String nome = "Kelvin";
  bool flutter = true;

  print("Nome: $nome, Idade: $idade, Altura: $altura, Flutter: $flutter");
}

void estruturasDeCOntrole() {
  int idade = 19;

  print('-----Validação de idade---- ');
  if (idade >= 18) {
    print("Maior de Idade!");
  } else {
    print("Menor de idade!");
  }
}

String apresentarAluno(String nome, int idade, bool flutter) {
  return "Olá, meu nome é $nome, tenho $idade anos e estou aprendendo Flutter: $flutter";
}

void listasEMapas() {
  print("---Linguagens---");
  List<String> nome = ["Java", "Python", "C"];
  nome.forEach((linguagem) => print("Linguagem: $linguagem"));

  Map<String, int> materia = {
    "PLP": 15,
    "PDM": 20,
    "POO": 20
  };

  materia.forEach((disciplina, horas) {
    print("Na matéria de $disciplina, estudei $horas horas");
  });
}

class MyApp extends StatelessWidget {
  const MyApp({super.key});

  @override
  Widget build(BuildContext context) {
    return MaterialApp(
      title: 'Flutter Demo',
      theme: ThemeData(
        colorScheme: ColorScheme.fromSeed(seedColor: Colors.deepPurple),
      ),
      home: const MyHomePage(title: 'Flutter Demo Home Page'),
    );
  }
}

class MyHomePage extends StatefulWidget {
  const MyHomePage({super.key, required this.title});

  final String title;

  @override
  State<MyHomePage> createState() => _MyHomePageState();
}

class _MyHomePageState extends State<MyHomePage> {
  int _counter = 0;

  void _incrementCounter() {
    setState(() {
      _counter++;
    });
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        backgroundColor: Theme.of(context).colorScheme.inversePrimary,
        title: Text(widget.title),
      ),
      body: Center(
        child: Column(
          mainAxisAlignment: MainAxisAlignment.center,
          children: <Widget>[
            const Text('You have pushed the button this many times:'),
            Text(
              '$_counter',
              style: Theme.of(context).textTheme.headlineMedium,
            ),
          ],
        ),
      ),
      floatingActionButton: FloatingActionButton(
        onPressed: _incrementCounter,
        tooltip: 'Increment',
        child: const Icon(Icons.add),
      ),
    );
  }
}
