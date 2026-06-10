import random

print("Welcome to the Guessing Game!")

low = int(input("Enter the lower bound:     "))
high = int(input("Enter the upper bound:     "))

print(f"Guess a number between {low} and {high}.")

num = random.randint(low, high)
ch = 9
gc = 0

while gc < ch:
    guess = int(input("Enter your guess:   "))
    gc += 1
    if guess == num:
        print(f"Congratulations! You've guessed the number in {gc} tries.")
        break
    elif guess > num:
        print("Too high! Try again.")
    else:
        print("Too low! Try again.")
else:
    print(f"Sorry, you've used all {ch} chances. The number was {num}.")    