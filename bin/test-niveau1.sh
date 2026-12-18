#!/bin/bash
URL="${URL:-http://localhost:8000}"
a41=$(printf 'a%.0s' $(seq 41))
ok=0; ko=0

cas() {
    local id="$1" attendu="$2" client="$3" menu="$4" couverts="$5" debut="$6" fin="$7"
    php bin/init-db.php >/dev/null
    local rep
    rep=$(curl -s --data-urlencode "client=$client" --data-urlencode "menu=$menu" \
        --data-urlencode "couverts=$couverts" --data-urlencode "date_debut=$debut" \
        --data-urlencode "date_fin=$fin" --data-urlencode "date_jour=2026-03-02" \
        "$URL/reserver" | grep -oE 'class="message (succes|erreur)">[^<]*')
    local obtenu
    if [[ "$rep" == *'message succes'* ]]; then
        obtenu="Accepte"
    else
        obtenu=$(echo "$rep" | grep -oE '>(R[0-9]|B[0-9])' | tr -d '>')
        obtenu="${obtenu:-RIEN}"
    fi
    if [ "$obtenu" == "$attendu" ]; then
        echo "OK   $id (attendu $attendu)"; ok=$((ok+1))
    else
        echo "ECHEC $id : attendu $attendu, obtenu $obtenu"; ko=$((ko+1))
    fi
}

cas N1-01 R1 ""        classique 20 2026-04-10 2026-04-10
cas N1-02 R1 "   "     classique 20 2026-04-10 2026-04-10
cas N1-03 R1 "$a41"    classique 20 2026-04-10 2026-04-10
cas N1-04 R1 Rakoto    classique 0   2026-04-10 2026-04-10
cas N1-05 R1 Rakoto    classique 51  2026-04-10 2026-04-10
cas N1-06 R1 Rakoto    classique abc 2026-04-10 2026-04-10
cas N1-07 R1 Rakoto    classique "12,5" 2026-04-10 2026-04-10
cas N1-08 R1 Rakoto    poulet    20 2026-04-10 2026-04-10
cas N1-09 Accepte Rakoto classique 50 2026-04-20 2026-04-20
cas N1-10 R2 Rakoto    classique 20 2026-04-12 2026-04-11
cas N1-11 R2 Rakoto    classique 20 2026-02-30 2026-02-30
cas N1-12 R2 Rakoto    classique 20 10/04/2026 10/04/2026
cas N1-13 R2 Rakoto    classique 20 2026-04-10 2026-04-15
cas N1-14 Accepte Rakoto classique 20 2026-04-27 2026-05-01
cas N1-15 R3 Rakoto    classique 20 2026-03-02 2026-03-02
cas N1-16 R3 Rakoto    classique 20 2026-03-03 2026-03-03
cas N1-17 Accepte Rakoto classique 20 2026-03-04 2026-03-04
cas N1-18 Accepte Rakoto classique 10 2026-03-11 2026-03-11
cas N1-19 R4 Rakoto    classique 11 2026-03-11 2026-03-11
cas N1-20 Accepte Rakoto classique 10 2026-03-12 2026-03-14
cas N1-21 R4 Rakoto    classique 11 2026-03-12 2026-03-14
cas N1-22 Accepte Rakoto classique 40 2026-03-10 2026-03-10
cas N1-23 R4 Rakoto    classique 11 2026-03-08 2026-03-12
cas N1-24 Accepte Rakoto classique 50 2026-03-20 2026-03-22

php bin/init-db.php >/dev/null
echo "----"
echo "$ok OK, $ko ECHEC"
