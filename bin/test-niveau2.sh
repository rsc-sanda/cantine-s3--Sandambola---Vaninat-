#!/bin/bash
URL="${URL:-http://localhost:8000}"
ok=0; ko=0

verifier() {
    local id="$1" attendu="$2" obtenu="$3"
    if [ "$obtenu" == "$attendu" ]; then
        echo "OK   $id (attendu $attendu)"; ok=$((ok+1))
    else
        echo "ECHEC $id : attendu $attendu, obtenu $obtenu"; ko=$((ko+1))
    fi
}

prix() {
    local id="$1" attendu="$2" menu="$3" couverts="$4" debut="$5" fin="$6"
    php bin/init-db.php >/dev/null
    local rep
    rep=$(curl -s --data-urlencode "client=Rakoto" --data-urlencode "menu=$menu" \
        --data-urlencode "couverts=$couverts" --data-urlencode "date_debut=$debut" \
        --data-urlencode "date_fin=$fin" --data-urlencode "date_jour=2026-03-02" "$URL/reserver")
    local obtenu
    obtenu=$(echo "$rep" | grep -oE 'Montant : [0-9 ]+ Ar' | sed 's/Montant : //')
    verifier "$id" "$attendu" "${obtenu:-RIEN}"
}

annuler() {
    local id="$1" attendu="$2" numero="$3" jour="$4"
    php bin/init-db.php >/dev/null
    local rep
    rep=$(curl -s --data-urlencode "date_jour=$jour" "$URL/annuler/$numero" \
        | grep -oE 'class="message (succes|erreur)">[^<]*')
    local obtenu
    if [[ "$rep" == *'message succes'* ]]; then
        obtenu=$(echo "$rep" | grep -oE 'Remboursement : [0-9 ]+ Ar' | sed 's/Remboursement : //')
    else
        obtenu=$(echo "$rep" | grep -oE '>R[0-9]' | tr -d '>')
    fi
    verifier "$id" "$attendu" "${obtenu:-RIEN}"
}

prix N2-01 "60 000 Ar"  classique 20 2026-04-10 2026-04-10
prix N2-02 "90 000 Ar"  zebu 10 2026-04-13 2026-04-14
prix N2-03 "30 000 Ar"  classique 10 2026-03-07 2026-03-07
prix N2-04 "33 000 Ar"  classique 10 2026-03-06 2026-03-06
prix N2-05 "5 000 Ar"   zebu 1 2026-03-05 2026-03-05
prix N2-06 "297 000 Ar" classique 33 2026-05-05 2026-05-07
prix N2-07 "270 000 Ar" classique 25 2026-05-12 2026-05-15
prix N2-08 "425 300 Ar" zebu 21 2026-05-18 2026-05-22
prix N2-09 "467 800 Ar" zebu 21 2026-03-04 2026-03-08

annuler N2-10 "648 000 Ar" 1 2026-03-02
annuler N2-11 "120 000 Ar" 6 2026-03-02
annuler N2-12 "30 000 Ar"  7 2026-03-02
annuler N2-13 "27 000 Ar"  8 2026-03-02
annuler N2-14 "202 500 Ar" 2 2026-03-06
annuler N2-15 "0 Ar"       3 2026-03-02
annuler N2-16 "0 Ar"       9 2026-03-02
annuler N2-17 "R8"         5 2026-03-02
annuler N2-18 "R8"         4 2026-03-02
annuler N2-19 "R8"         99 2026-03-02

php bin/init-db.php >/dev/null
echo "----"
echo "$ok OK, $ko ECHEC"
