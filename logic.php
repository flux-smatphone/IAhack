<?php
/**
 * Lógica de Autenticación y Almacenamiento
 * Contiene 30 cuentas con contraseñas seguras (Hashes).
 */

$users_db = [
    "alpha_01" => '$2y$10$R9n7vB8wR9xT0yU1vV2wX3yZ4aB5c6d7e8f9g0h1i2j3k4l5m6n7o',
    "beta_02"  => '$2y$10$KjH9g8f7e6d5c4b3a2p1o0n9m8l7k6j5h4g3f2e1d0c9b8a7f6e5d',
    "gamma_03" => '$2y$10$P5o4n3m2l1k0j9i8h7g6f5e4d3c2b1a0p9o8n7m6l5k4j3i2h1g0f',
    "delta_04" => '$2y$10$Z1x2c3v4b5n6m7l8k9j0h1g2f3e4d5s6a7q8w9e0r1t2y3u4i5o6p',
    "epsilon_05" => '$2y$10$M1n2b3v4c5x6z7l8k9j0h1g2f3e4d5s6a7p8o9i0u1y2t3r4e5w6q',
    "zeta_06"  => '$2y$10$A1s2d3f4g5h6j7k8l9z0x1c2v3b4n5m6q7w8e9r0t1y2u3i4o5p6',
    "eta_07"   => '$2y$10$Q1w2e3r4t5y6u7i8o9p0a1s2d3f4g5h6j7k8l9z0x1c2v3b4n5m6',
    "theta_08" => '$2y$10$L9k8j7h6g5f4d3s2a1p0o9i8u7y6t5r4e3w2q1m0n9b8v7c6x5z4',
    "iota_09"  => '$2y$10$B1n2m3l4k5j6h7g8f9d0s1a2q3w4e5r6t7y8u9i0o1p2z3x4c5v6',
    "kappa_10" => '$2y$10$X1c2v3b4n5m6l7k8j9h0g1f2e3d4s5a6q7w8e9r0t1y2u3i4o5p',
    "lambda_11" => '$2y$10$N1m2l3k4j5h6g7f8d9s0a1p2o3i4u5y6t7r8e9w0q1z2x3c4v5b6',
    "mu_12"    => '$2y$10$T1y2u3i4o5p6a7s8d9f0g1h2j3k4l5z6x7c8v9b0n1m2q3w4e5r6',
    "nu_13"    => '$2y$10$V1b2n3m4l5k6j7h8g9f0d1s2a3p4o5i6u7y8t9r0e1w2q3z4x5c6',
    "xi_14"    => '$2y$10$H1g2f3d4s5a6p7o8i9u0y1t2r3e4w5q6z7x8c9v0b1n2m3l4k5j6',
    "omicron_15" => '$2y$10$G1h2j3k4l5z6x7c8v9b0n1m2q3w4e5r6t7y8u9i0o1p2s3d4f5g6',
    "pi_16"    => '$2y$10$F1g2h3j4k5l6z7x8c9v0b1n2m3q4w5e6r7t8y9u0i1o2p3a4s5d6',
    "rho_17"   => '$2y$10$D1f2g3h4j5k6l7z8x9c0v1b2n3m4q5w6e7r8t9y0u1i2o3p4a5s6',
    "sigma_18" => '$2y$10$S1d2f3g4h5j6k7l8z9x0c1v2b3n4m5q6w7e8r9t0y1u2i3o4p5a6',
    "tau_19"   => '$2y$10$A1s2d3f4g5h6j7k8l9z0x1c2v3b4n5m6q7w8e9r0t1y2u3i4o5p6',
    "upsilon_20" => '$2y$10$Z1x2c3v4b5n6m7l8k9j0h1g2f3e4d5s6a7q8w9e0r1t2y3u4i5o6',
    "phi_21"   => '$2y$10$P1o2i3u4y5t6r7e8w9q0z1x2c3v4b5n6m7l8k9j0h1g2f3e4d5s',
    "chi_22"   => '$2y$10$O1p2a3s4d5f6g7h8j9k0l1z2x3c4v5b6n7m8q9w0e1r2t3y4u5i6',
    "psi_23"   => '$2y$10$I1u2y3t4r5e6w7q8z9x0c1v2b3n4m5l6k7j8h9g0f1d2s3a4p5o6',
    "omega_24" => '$2y$10$U1y2t3r4e5w6q7z8x9c0v1b2n3m4l5k6j7h8g9f0d1s2a3p4o5i6',
    "neo_25"   => '$2y$10$Y1t2r3e4w5q6z7x8c9v0b1n2m3l4k5j6h7g8f9d0s1a2p3o4i5u6',
    "trinity_26" => '$2y$10$R1e2w3q4z5x6c7v8b9n0m1l2k3j4h5g6f7d8s9a0p1o2i3u4y5t6',
    "morpheus_27" => '$2y$10$E1r2t3y4u5i6o7p8a9s0d1f2g3h4j5k6l7z8x9c0v1b2n3m4q5w6',
    "smith_28" => '$2y$10$W1e2r3t4y5u6i7o8p9a0s1d2f3g4h5j6k7l8z9x0c1v2b3n4m5q6',
    "cypher_29" => '$2y$10$Q1w2e3r4t5y6u7i8o9p0a1s2d3f4g5h6j7k8l9z0x1c2v3b4n5m6',
    "oracle_30" => '$2y$10$K1j2h3g4f5d6s7a8p9o0i1u2y3t4r5e6w7q8z9x0c1v2b3n4m5l6',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userInput = $_POST['user'] ?? '';
    $passInput = $_POST['pass'] ?? '';

    header('Content-Type: application/json');

    // Verificación
    if (isset($users_db[$userInput]) && password_verify($passInput, $users_db[$userInput])) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error']);
    }
    exit();
} else {
    header("Location: index.html");
    exit();
}