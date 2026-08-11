<?php

declare(strict_types=1);

return [
    /**
     * Janela do alerta de novo acesso. Um IP já conhecido só volta a gerar e-mail depois
     * desse período sem aparecer — sem isso, o mesmo computador nunca mais avisaria, nem
     * quando a sessão do "manter conectado" fosse retomada meses depois de outro lugar.
     */
    'new_login_alert_days' => (int) env('NEW_LOGIN_ALERT_DAYS', 30),
];
