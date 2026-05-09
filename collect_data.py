import cv2
import mediapipe as mp
import csv
import os

print("Starting program...")

# ========= GESTURE LABEL =========
label = "THANK YOU"

# ========= NUMBER OF SAMPLES =========
max_frames = 300

# ========= CSV FILE =========
csv_file = "gesture_data.csv"

# ========= CREATE NEW FILE =========
# Delete old dataset manually if needed

cap = cv2.VideoCapture(0)

if not cap.isOpened():
    print("Camera not opening")
    exit()

print("Camera started")

mp_hands = mp.solutions.hands
mp_draw = mp.solutions.drawing_utils

frame_count = 0

cv2.namedWindow("Gesture Collection")

with mp_hands.Hands(
    static_image_mode=False,
    max_num_hands=1,
    min_detection_confidence=0.7,
    min_tracking_confidence=0.7
) as hands:

    with open(csv_file, "a", newline="") as f:

        writer = csv.writer(f)

        print("Collecting data for:", label)

        while True:

            ret, frame = cap.read()

            if not ret:
                continue

            # Flip frame
            frame = cv2.flip(frame, 1)

            # Convert to RGB
            rgb = cv2.cvtColor(frame, cv2.COLOR_BGR2RGB)

            # Process hand
            results = hands.process(rgb)

            # Draw rectangle guide
            cv2.rectangle(
                frame,
                (150, 80),
                (500, 430),
                (0, 255, 0),
                2
            )

            if results.multi_hand_landmarks:

                for hand in results.multi_hand_landmarks:

                    # Draw landmarks
                    mp_draw.draw_landmarks(
                        frame,
                        hand,
                        mp_hands.HAND_CONNECTIONS
                    )

                    landmarks = []

                    # Wrist as base point
                    base_x = hand.landmark[0].x
                    base_y = hand.landmark[0].y

                    # Extract normalized landmarks
                    for lm in hand.landmark:

                        landmarks.append(lm.x - base_x)
                        landmarks.append(lm.y - base_y)

                    # Save only complete hand
                    if len(landmarks) == 42:

                        writer.writerow(
                            landmarks + [label]
                        )

                        frame_count += 1

                        print(
                            f"Collected: {frame_count}/{max_frames}"
                        )

            # Display info
            cv2.putText(
                frame,
                f"Gesture: {label}",
                (20, 50),
                cv2.FONT_HERSHEY_SIMPLEX,
                1,
                (0, 255, 0),
                2
            )

            cv2.putText(
                frame,
                f"Samples: {frame_count}/{max_frames}",
                (20, 100),
                cv2.FONT_HERSHEY_SIMPLEX,
                1,
                (255, 255, 0),
                2
            )

            cv2.putText(
                frame,
                "Press ESC to Exit",
                (20, 150),
                cv2.FONT_HERSHEY_SIMPLEX,
                0.8,
                (0, 0, 255),
                2
            )

            # Show frame
            cv2.imshow("Gesture Collection", frame)

            key = cv2.waitKey(1)

            # Stop after enough samples
            if frame_count >= max_frames:

                print("Done collecting data")

                break

            # ESC key
            if key == 27:

                print("Stopped manually")

                break

cap.release()

cv2.destroyAllWindows()

print("Dataset saved successfully")