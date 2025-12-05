<?php

namespace App\Http\Controllers;

use App\Models\Card;
use Illuminate\Http\Request;

class GameController extends Controller
{
    public function index(Request $request){
        $this->initialize($request);

        $userCards = $request->session()->get('userCards');
        $pcCards = $request->session()->get('pcCards');

        return view('game.index', compact(['userCards', 'pcCards']));
    }

    private function initialize(Request $request){
        $request->session()->forget('userCards');
        $request->session()->forget('pcCards');

        $cards = Card::all();
        $userCards = $cards->random($cards->count() / 2);
        $userCards = $userCards->shuffle();

        $pcCards = $cards->except($userCards->pluck('id')->toArray());
        $pcCards = $pcCards->shuffle();

        $request->session()->put('userCards', $userCards);
        $request->session()->put('pcCards', $pcCards);

        $request->session()->put('userTurn', true);
    }

    public function turn(Request $request){
        $userCards = $request->session()->get('userCards');

        $card = $userCards->get(0);
        
        return view('game.turn', compact('card'));
    }

    public function battle(Request $request){
        $request->validate([
            'radioDefault' => ['required']
        ]);

        $userCards = $request->session()->get('userCards');
        $userCard = $userCards->get(0);

        $pcCards = $request->session()->get('pcCards');
        $pcCard = $pcCards->get(0);

        $userWin = false;
        $draw = false;
        switch($request->radioDefault){
            case 1:
                if($userCard->height > $pcCard->height){
                    $userWin = true;
                }elseif($userCard->height < $pcCard->height){
                    $userWin = false;
                }else{
                    $draw = true;
                }
                break;
            case 2:
                if($userCard->weight > $pcCard->weight){
                    $userWin = true;
                }elseif($userCard->weight < $pcCard->weight){
                    $userWin = false;
                }else{
                    $draw = true;
                }
                break;
            case 3:
                if($userCard->strength > $pcCard->strength){
                    $userWin = true;
                }elseif($userCard->strength < $pcCard->strength){
                    $userWin = false;
                }else{
                    $draw = true;
                }
                break;
            case 4:
                if($userCard->sorcery > $pcCard->sorcery){
                    $userWin = true;
                }elseif($userCard->sorcery < $pcCard->sorcery){
                    $userWin = false;
                }else{
                    $draw = true;
                }
                break;
            default:
                $userWin = false;
                $draw = false;
        }

        $userCards = $userCards->except($userCard->id);
        $pcCards = $pcCards->except($pcCard->id);
        if($userWin){
            $userCards = $userCards->push($userCard);
            $userCards = $userCards->push($pcCard);
        }elseif(!$draw){
            $pcCards = $pcCards->push($pcCard);
            $pcCards = $pcCards->push($userCard);
        }else{
            $userCards = $userCards->push($userCard);
            $pcCards = $pcCards->push($pcCard);
        }

        $request->session()->put('userCards', $userCards);
        $request->session()->put('pcCards', $pcCards);

        return view('game.battle', compact(['userCard', 'pcCard', 'userWin', 'draw']));
    }

    public function initial(Request $request){
        $userCards = $request->session()->get('userCards');
        $pcCards = $request->session()->get('pcCards');

        return view('game.index', compact(['userCards', 'pcCards']));
    }
}
