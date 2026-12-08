graph LR
place0(["submitted"])
place1(("ham"))
place2(("potential_spam"))
place3(("spam"))
place4(("rejected"))
place5(("published"))
place0-->|"accept"|place1
place0-->|"might_be_spam"|place2
place0-->|"reject_spam"|place3
place2-->|"publish"|place5
place2-->|"reject"|place4
place1-->|"publish_ham"|place5
place1-->|"reject_ham"|place4
