<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfessorController extends Controller
{
    public function index(){
        $professor = Professor::all();
        return view ('professor.index', compact('professor'));
    }

    public function create(){
        return view ('professor.create');
    }

    public function store(Request $request){
        Professor::create($request->all());
        return redirect()-> route('professor.index');
    }

    public function edit(Professor $professor){
        return view('professor.edit', compact ('Professor'));
    }

    public function update(Professor $professor){
        $professor->update($request->all());
        return rendirect()->route('professor,index');
    }

    public function destroy(Professor $professor){
        $aluno->delete();
        return rendirect()->route('professor.index');
    }

}

