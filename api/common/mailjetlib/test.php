

<?php
error_reporting(E_ALL);
ini_set("display_errors",1);
  /*
  This call sends a message to the given recipient with vars and custom vars.
  */
  require 'vendor/autoload.php';
  use \Mailjet\Resources;
  $mj = new \Mailjet\Client('5c3b149dc97efb0b0dc052384f3e3d67','c3a206e3f968d7be8dda84ff5c5d0b7a',true,['version' => 'v3.1']);
  $body = [
    'Messages' => [
      [
        'From' => [
          'Email' => "noreplay@edtechsociety.com.mx",
          'Name' => "EdTech Society Team"
        ],
        'To' => [
          [
            'Email' => "hipolito.ruiz@clevertechnology.com.mx",
            'Name' => "Hipolito Ruiz"
          ]
        ],
        'TemplateID' => 2221584,
        'TemplateLanguage' => true,
        'Subject' => "Bienvenido a EdTech Society",
        // 'Variables' => json_decode('{}', true)
      ]
    ]
  ];
  $response = $mj->post(Resources::$Email, ['body' => $body]);
  var_dump($response->getData());
  print_r("ok");
?>